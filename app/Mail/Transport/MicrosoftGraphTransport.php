<?php

namespace App\Mail\Transport;

use GuzzleHttp\Client;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/**
 * Sends mail through the Microsoft Graph API (Azure app registration) using the
 * OAuth2 client-credentials flow. Selected from admin SMTP Settings by choosing
 * the "Microsoft" type, which sets MAIL_DRIVER=microsoft.
 *
 * Required env (set via the admin form): MAIL_TENANT_ID, MAIL_CLIENT_ID,
 * MAIL_CLIENT_SECRET, MAIL_FROM_ADDRESS (the sending mailbox), MAIL_FROM_NAME.
 *
 * Azure app registration needs the Application permission Microsoft Graph
 * "Mail.Send" with admin consent granted.
 */
class MicrosoftGraphTransport extends AbstractTransport
{
    protected $tenantId;
    protected $clientId;
    protected $clientSecret;
    protected $fromAddress;

    public function __construct($tenantId, $clientId, $clientSecret, $fromAddress = null)
    {
        parent::__construct();

        $this->tenantId     = $tenantId;
        $this->clientId     = $clientId;
        $this->clientSecret = $clientSecret;
        $this->fromAddress  = $fromAddress;
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        // The mailbox to send "as": the message From, falling back to the
        // configured global From address.
        $from   = $email->getFrom();
        $sender = !empty($from) ? $from[0]->getAddress() : $this->fromAddress;

        if (empty($sender)) {
            throw new \RuntimeException('Microsoft Graph: no sender address (set MAIL_FROM_ADDRESS).');
        }

        $payload = [
            'message' => [
                'subject' => $email->getSubject(),
                'body' => [
                    'contentType' => $email->getHtmlBody() !== null ? 'HTML' : 'Text',
                    'content'     => $email->getHtmlBody() ?? $email->getTextBody() ?? '',
                ],
                'toRecipients'  => $this->mapAddresses($email->getTo()),
                'ccRecipients'  => $this->mapAddresses($email->getCc()),
                'bccRecipients' => $this->mapAddresses($email->getBcc()),
            ],
            'saveToSentItems' => false,
        ];

        if ($replyTo = $email->getReplyTo()) {
            $payload['message']['replyTo'] = $this->mapAddresses($replyTo);
        }

        $attachments = [];
        foreach ($email->getAttachments() as $attachment) {
            $headers  = $attachment->getPreparedHeaders();
            $filename = $headers->getHeaderParameter('Content-Disposition', 'filename')
                ?? $headers->getHeaderParameter('Content-Type', 'name')
                ?? 'attachment';
            $attachments[] = [
                '@odata.type'  => '#microsoft.graph.fileAttachment',
                'name'         => $filename,
                'contentType'  => $attachment->getMediaType() . '/' . $attachment->getMediaSubtype(),
                'contentBytes' => base64_encode($attachment->getBody()),
            ];
        }
        if (!empty($attachments)) {
            $payload['message']['attachments'] = $attachments;
        }

        $client = new Client(['timeout' => 30]);
        $client->post(
            'https://graph.microsoft.com/v1.0/users/' . rawurlencode($sender) . '/sendMail',
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getAccessToken(),
                    'Content-Type'  => 'application/json',
                ],
                'json' => $payload,
            ]
        );
    }

    protected function getAccessToken(): string
    {
        $client = new Client(['timeout' => 30]);
        $response = $client->post(
            'https://login.microsoftonline.com/' . $this->tenantId . '/oauth2/v2.0/token',
            [
                'form_params' => [
                    'client_id'     => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'scope'         => 'https://graph.microsoft.com/.default',
                    'grant_type'    => 'client_credentials',
                ],
            ]
        );

        $data = json_decode((string) $response->getBody(), true);

        if (empty($data['access_token'])) {
            throw new \RuntimeException('Microsoft Graph: failed to obtain access token.');
        }

        return $data['access_token'];
    }

    /**
     * @param  Address[]  $addresses
     */
    protected function mapAddresses(array $addresses): array
    {
        return array_map(function (Address $a) {
            return ['emailAddress' => ['address' => $a->getAddress(), 'name' => $a->getName()]];
        }, $addresses);
    }

    public function __toString(): string
    {
        return 'microsoft';
    }
}
