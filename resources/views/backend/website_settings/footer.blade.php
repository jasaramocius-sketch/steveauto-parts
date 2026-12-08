@extends('backend.layouts.app')

@section('content')

        @include('backend.inc.page_header', [
        'title'  => translate('Website Footer'),
        'crumbs' => [ translate('Content & Marketing') => null ],
    ])

	<!-- Language -->
    {{-- Language tabs hidden: the store runs in English only. Un-comment this block to bring them back. --}}
    {{--
    <ul class="nav nav-tabs nav-fill border-light">
        @foreach (\App\Models\Language::all() as $key => $language)
            <li class="nav-item">
                <a class="nav-link text-reset @if ($language->code == $lang) active @else bg-soft-dark border-light border-left-0 @endif py-3" href="{{ route('website.footer', ['lang'=> $language->code] ) }}">
                    <img src="{{ static_asset('assets/img/flags/'.$language->code.'.png') }}" height="11" class="mr-1">
                    <span>{{$language->name}}</span>
                </a>
            </li>
        @endforeach
    </ul>
    --}}

	<!-- Footer Widget -->
    <div class="card">
    	<div class="card-header">
    		<h6 class="fw-600 mb-0">{{ translate('Footer Widget') }}</h6>
    	</div>
    	<div class="card-body">
    		<div class="row gutters-10">
				<!-- About Widget -->
    			<div class="col-lg-6">
    				<div class="card shadow-none bg-light">
    					<div class="card-header">
    						<h6 class="mb-0">{{ translate('About Widget') }}</h6>
    					</div>
    					<div class="card-body">
    						<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
    							@csrf
								<!-- Show About toggle -->
								<div class="form-group row">
									<label class="col-md-5 col-form-label">{{ translate('Show About on Footer?') }}</label>
									<div class="col-md-7">
										<label class="aiz-switch aiz-switch-success mb-0">
											<input type="hidden" name="types[]" value="show_footer_about">
											<input type="checkbox" name="show_footer_about" @if( get_setting('show_footer_about', 'on') == 'on') checked @endif>
											<span></span>
										</label>
									</div>
								</div>
								<!-- Show Subscribe toggle -->
								<div class="form-group row">
									<label class="col-md-5 col-form-label">{{ translate('Show Newsletter Subscribe?') }}</label>
									<div class="col-md-7">
										<label class="aiz-switch aiz-switch-success mb-0">
											<input type="hidden" name="types[]" value="show_footer_subscribe">
											<input type="checkbox" name="show_footer_subscribe" @if( get_setting('show_footer_subscribe', 'on') == 'on') checked @endif>
											<span></span>
										</label>
									</div>
								</div>
								<!-- Show App Store links toggle -->
								<div class="form-group row">
									<label class="col-md-5 col-form-label">{{ translate('Show App Store Links?') }}</label>
									<div class="col-md-7">
										<label class="aiz-switch aiz-switch-success mb-0">
											<input type="hidden" name="types[]" value="show_footer_apps">
											<input type="checkbox" name="show_footer_apps" @if( get_setting('show_footer_apps', 'on') == 'on') checked @endif>
											<span></span>
										</label>
									</div>
								</div>
								<!-- Footer Logo -->
    							<div class="form-group">
    			                    <label class="form-label" for="signinSrEmail">{{ translate('Footer Logo') }}</label>
    			                    <div class="input-group " data-toggle="aizuploader" data-type="image">
    			                        <div class="input-group-prepend">
    			                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
    			                        </div>
    			                        <div class="form-control file-amount">{{ translate('Choose File') }}</div>
    									<input type="hidden" name="types[]" value="footer_logo">
    			                        <input type="hidden" name="footer_logo" class="selected-files" value="{{ get_setting('footer_logo') }}">
    			                    </div>
    								<div class="file-preview"></div>
    			                </div>
								<!-- About description -->
    			                <div class="form-group">
    								<label>{{ translate('About description') }} ({{ translate('Translatable') }})</label>
    								<input type="hidden" name="types[][{{ $lang }}]" value="about_us_description">
    								<textarea class="aiz-text-editor form-control" name="about_us_description" data-buttons='[["font", ["bold", "underline", "italic"]],["para", ["ul", "ol"]],["view", ["undo","redo"]]]' placeholder="Type.." data-min-height="150">
                                        {!! get_setting('about_us_description',null,$lang); !!}
                                    </textarea>
    							</div>
								<!-- Play Store Link -->
                                <div class="form-group">
                                    <label>{{ translate('Play Store Link') }}</label>
                                    <input type="hidden" name="types[]" value="play_store_link">
                                    <input type="text" class="form-control" placeholder="http://" name="play_store_link" value="{{ get_setting('play_store_link') }}">
                                </div>
								<!-- App Store Link -->
                                <div class="form-group">
                                    <label>{{ translate('App Store Link') }}</label>
                                    <input type="hidden" name="types[]" value="app_store_link">
                                    <input type="text" class="form-control" placeholder="http://" name="app_store_link" value="{{ get_setting('app_store_link') }}">
                                </div>
								<!-- Update Button -->
    							<div class="text-right">
    								<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    							</div>
    						</form>
    					</div>
    				</div>
    			</div>

				<!-- Contact Info Widget (Footer Column 4) -->
    			<div class="col-lg-6">
                    <div class="card shadow-none bg-light">
    					<div class="card-header">
    						<h6 class="mb-0">{{ translate('Footer Column 4 — Contact Info') }}</h6>
    					</div>
    					<div class="card-body">
                            <form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
    							@csrf
								<!-- Show Contact toggle -->
								<div class="form-group row">
									<label class="col-md-5 col-form-label">{{ translate('Show Contact Column on Footer?') }}</label>
									<div class="col-md-7">
										<label class="aiz-switch aiz-switch-success mb-0">
											<input type="hidden" name="types[]" value="show_footer_contact">
											<input type="checkbox" name="show_footer_contact" @if( get_setting('show_footer_contact', 'on') == 'on') checked @endif>
											<span></span>
										</label>
									</div>
								</div>
								<!-- Contact address -->
                                <div class="form-group">
    								<label>{{ translate('Contact address') }} ({{ translate('Translatable') }})</label>
    								<input type="hidden" name="types[][{{ $lang }}]" value="contact_address">
    								<input type="text" class="form-control" placeholder="{{ translate('Address') }}" name="contact_address" value="{{ get_setting('contact_address',null,$lang) }}">
    							</div>
								<!-- Contact phone -->
                                <div class="form-group">
    								<label>{{ translate('Contact phone') }}</label>
    								<input type="hidden" name="types[]" value="contact_phone">
    								<input type="text" class="form-control" placeholder="{{ translate('Phone') }}" name="contact_phone" value="{{ get_setting('contact_phone') }}">
    							</div>
								<!-- Contact email -->
                                <div class="form-group">
    								<label>{{ translate('Contact email') }}</label>
    								<input type="hidden" name="types[]" value="contact_email">
    								<input type="text" class="form-control" placeholder="{{ translate('Email') }}" name="contact_email" value="{{ get_setting('contact_email') }}">
    							</div>
								<!-- Update Button -->
    							<div class="text-right">
    								<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    							</div>
    						</form>
    					</div>
    				</div>
    			</div>

				<!-- Footer Column 1 — Information (Link Widget One) -->
                <div class="col-lg-6">
                    <div class="card shadow-none bg-light">
    					<div class="card-header">
    						<h6 class="mb-0">{{ translate('Footer Column 1 — Information') }}</h6>
    					</div>
    					<div class="card-body">
                            <form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
								<!-- Show toggle -->
								<div class="form-group row">
									<label class="col-md-5 col-form-label">{{ translate('Show Column on Footer?') }}</label>
									<div class="col-md-7">
										<label class="aiz-switch aiz-switch-success mb-0">
											<input type="hidden" name="types[]" value="show_footer_widget_one">
											<input type="checkbox" name="show_footer_widget_one" @if( get_setting('show_footer_widget_one', 'on') == 'on') checked @endif>
											<span></span>
										</label>
									</div>
								</div>
								<!-- Title -->
    							<div class="form-group">
    								<label>{{ translate('Column Title') }} ({{ translate('Translatable') }})</label>
    								<input type="hidden" name="types[][{{ $lang }}]" value="widget_one">
    								<input type="text" class="form-control" placeholder="{{ translate('Information') }}" name="widget_one" value="{{ get_setting('widget_one',null,$lang) }}">
    							</div>
								<!-- Links -->
    			                <div class="form-group">
    								<label>{{ translate('Links') }} - ({{ translate('Translatable') }} {{ translate('Label') }})</label>
    								<div class="w1-links-target">
    									<input type="hidden" name="types[][{{ $lang }}]" value="widget_one_labels">
    									<input type="hidden" name="types[]" value="widget_one_links">
    									@if (get_setting('widget_one_labels',null,$lang) != null)
    										@foreach (json_decode(get_setting('widget_one_labels',null,$lang), true) as $key => $value)
                                                @php
														$widget_one_links = '';
														if(isset(json_decode(get_setting('widget_one_links'), true)[$key])) {
															$widget_one_links = json_decode(get_setting('widget_one_links'), true)[$key];
														}
													@endphp
    											<div class="row gutters-5">
    												<div class="col-4">
    													<div class="form-group">
    														<input type="text" class="form-control" placeholder="{{ translate('Label') }}" name="widget_one_labels[]" value="{{ $value }}">
    													</div>
    												</div>
    												<div class="col">
    													<div class="form-group">
    														<input type="text" class="form-control" placeholder="http://" name="widget_one_links[]" value="{{ $widget_one_links }}">
    													</div>
    												</div>
    												<div class="col-auto">
    													<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">
    														<i class="las la-times"></i>
    													</button>
    												</div>
    											</div>
    										@endforeach
    									@endif
    								</div>
    								<button
    									type="button"
    									class="btn btn-soft-secondary btn-sm"
    									data-toggle="add-more"
    									data-content='<div class="row gutters-5">
    										<div class="col-4">
    											<div class="form-group">
    												<input type="text" class="form-control" placeholder="{{translate('Label')}}" name="widget_one_labels[]">
    											</div>
    										</div>
    										<div class="col">
    											<div class="form-group">
    												<input type="text" class="form-control" placeholder="http://" name="widget_one_links[]">
    											</div>
    										</div>
    										<div class="col-auto">
    											<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">
    												<i class="las la-times"></i>
    											</button>
    										</div>
    									</div>'
    									data-target=".w1-links-target">
    									{{ translate('Add New') }}
    								</button>
    							</div>
								<!-- Update Button -->
    							<div class="text-right">
    								<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    							</div>
    						</form>
    					</div>
    				</div>
    			</div>

				<!-- Footer Column 3 — Customer Service (Link Widget Two) -->
                <div class="col-lg-6">
                    <div class="card shadow-none bg-light">
    					<div class="card-header">
    						<h6 class="mb-0">{{ translate('Footer Column 3 — Customer Service') }}</h6>
    					</div>
    					<div class="card-body">
                            <form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
								<!-- Show toggle -->
								<div class="form-group row">
									<label class="col-md-5 col-form-label">{{ translate('Show Column on Footer?') }}</label>
									<div class="col-md-7">
										<label class="aiz-switch aiz-switch-success mb-0">
											<input type="hidden" name="types[]" value="show_footer_widget_two">
											<input type="checkbox" name="show_footer_widget_two" @if( get_setting('show_footer_widget_two', 'on') == 'on') checked @endif>
											<span></span>
										</label>
									</div>
								</div>
								<!-- Title -->
    							<div class="form-group">
    								<label>{{ translate('Column Title') }} ({{ translate('Translatable') }})</label>
    								<input type="hidden" name="types[][{{ $lang }}]" value="widget_two">
    								<input type="text" class="form-control" placeholder="{{ translate('Customer Service') }}" name="widget_two" value="{{ get_setting('widget_two',null,$lang) }}">
    							</div>
								<!-- Links -->
    			                <div class="form-group">
    								<label>{{ translate('Links') }} - ({{ translate('Translatable') }} {{ translate('Label') }})</label>
    								<div class="w2-links-target">
    									<input type="hidden" name="types[][{{ $lang }}]" value="widget_two_labels">
    									<input type="hidden" name="types[]" value="widget_two_links">
    									@if (get_setting('widget_two_labels',null,$lang) != null)
    										@foreach (json_decode(get_setting('widget_two_labels',null,$lang), true) as $key => $value)
                                                @php
														$widget_two_link_val = '';
														if(isset(json_decode(get_setting('widget_two_links'), true)[$key])) {
															$widget_two_link_val = json_decode(get_setting('widget_two_links'), true)[$key];
														}
													@endphp
    											<div class="row gutters-5">
    												<div class="col-4">
    													<div class="form-group">
    														<input type="text" class="form-control" placeholder="{{ translate('Label') }}" name="widget_two_labels[]" value="{{ $value }}">
    													</div>
    												</div>
    												<div class="col">
    													<div class="form-group">
    														<input type="text" class="form-control" placeholder="http://" name="widget_two_links[]" value="{{ $widget_two_link_val }}">
    													</div>
    												</div>
    												<div class="col-auto">
    													<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">
    														<i class="las la-times"></i>
    													</button>
    												</div>
    											</div>
    										@endforeach
    									@endif
    								</div>
    								<button
    									type="button"
    									class="btn btn-soft-secondary btn-sm"
    									data-toggle="add-more"
    									data-content='<div class="row gutters-5">
    										<div class="col-4">
    											<div class="form-group">
    												<input type="text" class="form-control" placeholder="{{translate('Label')}}" name="widget_two_labels[]">
    											</div>
    										</div>
    										<div class="col">
    											<div class="form-group">
    												<input type="text" class="form-control" placeholder="http://" name="widget_two_links[]">
    											</div>
    										</div>
    										<div class="col-auto">
    											<button type="button" class="mt-1 btn btn-icon btn-circle btn-sm btn-soft-danger" data-toggle="remove-parent" data-parent=".row">
    												<i class="las la-times"></i>
    											</button>
    										</div>
    									</div>'
    									data-target=".w2-links-target">
    									{{ translate('Add New') }}
    								</button>
    							</div>
								<!-- Update Button -->
    							<div class="text-right">
    								<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    							</div>
    						</form>
    					</div>
    				</div>
    			</div>

				<!-- Footer Column 2 — My Account (auto links, only title + toggle editable) -->
				<div class="col-lg-12">
					<div class="card shadow-none bg-light">
						<div class="card-header">
							<h6 class="mb-0">{{ translate('Footer Column 2 — My Account') }}</h6>
						</div>
						<div class="card-body">
							<form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
								@csrf
								<!-- Show toggle -->
								<div class="form-group row">
									<label class="col-md-3 col-form-label">{{ translate('Show Column on Footer?') }}</label>
									<div class="col-md-9">
										<label class="aiz-switch aiz-switch-success mb-0">
											<input type="hidden" name="types[]" value="show_footer_widget_my_account">
											<input type="checkbox" name="show_footer_widget_my_account" @if( get_setting('show_footer_widget_my_account', 'on') == 'on') checked @endif>
											<span></span>
										</label>
									</div>
								</div>
								<!-- Title -->
								<div class="form-group">
									<label>{{ translate('Column Title') }} ({{ translate('Translatable') }})</label>
									<input type="hidden" name="types[][{{ $lang }}]" value="widget_my_account">
									<input type="text" class="form-control" placeholder="{{ translate('My Account') }}" name="widget_my_account" value="{{ get_setting('widget_my_account',null,$lang) }}">
								</div>
								<p class="text-muted fs-13 mb-3">
									{{ translate('Links in this column are generated automatically based on the visitor’s login state: Login/Logout, Order History, My Wishlist, Track Order.') }}
								</p>
								<!-- Update Button -->
								<div class="text-right">
									<button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
								</div>
							</form>
						</div>
					</div>
				</div>

    		</div>
    	</div>
    </div>

	<!-- Footer Bottom -->
    <div class="card">
    	<div class="card-header">
    		<h6 class="fw-600 mb-0">{{ translate('Footer Bottom') }}</h6>
    	</div>
        <form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
           <div class="card-body">
				<!-- Copyright Widget -->
                <div class="card shadow-none bg-light">
                    <div class="card-header">
  						<h6 class="mb-0">{{ translate('Copyright Widget ') }}</h6>
  					</div>
                    <div class="card-body">
						<div class="form-group row">
							<label class="col-md-2 col-form-label">{{ translate('Show Copyright?') }}</label>
							<div class="col-md-9">
								<label class="aiz-switch aiz-switch-success mb-0">
									<input type="hidden" name="types[]" value="show_footer_copyright">
									<input type="checkbox" name="show_footer_copyright" @if( get_setting('show_footer_copyright', 'on') == 'on') checked @endif>
									<span></span>
								</label>
							</div>
						</div>
                        <div class="form-group">
                  			<label>{{ translate('Copyright Text') }} ({{ translate('Translatable') }})</label>
                  			<input type="hidden" name="types[][{{ $lang }}]" value="frontend_copyright_text">
                  			<textarea class="aiz-text-editor form-control" name="frontend_copyright_text" data-buttons='[["font", ["bold", "underline", "italic"]],["insert", ["link"]],["view", ["undo","redo"]]]' placeholder="Type.." data-min-height="150">
                                {!! get_setting('frontend_copyright_text',null,$lang) !!}
                            </textarea>
                  		</div>
                    </div>
                </div>

				<!-- Social Link Widget -->
                <div class="card shadow-none bg-light">
                  <div class="card-header">
						<h6 class="mb-0">{{ translate('Social Link Widget ') }}</h6>
					</div>
                  <div class="card-body">
                    <div class="form-group row">
                      <label class="col-md-2 col-from-label">{{translate('Show Social Links?')}}</label>
                      <div class="col-md-9">
                        <label class="aiz-switch aiz-switch-success mb-0">
                          <input type="hidden" name="types[]" value="show_social_links">
                          <input type="checkbox" name="show_social_links" @if( get_setting('show_social_links', 'on') == 'on') checked @endif>
                          <span></span>
                        </label>
                      </div>
                    </div>
                    <div class="form-group">
                        <label>{{ translate('Social Links') }}</label>
						<!-- Facebook Link -->
                        <div class="input-group form-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="lab la-facebook-f"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="facebook_link">
                            <input type="text" class="form-control" placeholder="http://" name="facebook_link" value="{{ get_setting('facebook_link')}}">
                        </div>
						<!-- Twitter Link -->
                        <div class="input-group form-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="lab la-twitter"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="twitter_link">
                            <input type="text" class="form-control" placeholder="http://" name="twitter_link" value="{{ get_setting('twitter_link')}}">
                        </div>
						<!-- Instagram Link -->
                        <div class="input-group form-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="lab la-instagram"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="instagram_link">
                            <input type="text" class="form-control" placeholder="http://" name="instagram_link" value="{{ get_setting('instagram_link')}}">
                        </div>
						<!-- Youtube Link -->
                        <div class="input-group form-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="lab la-youtube"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="youtube_link">
                            <input type="text" class="form-control" placeholder="http://" name="youtube_link" value="{{ get_setting('youtube_link')}}">
                        </div>
						<!-- Linkedin Link -->
                        <div class="input-group form-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="lab la-linkedin-in"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="linkedin_link">
                            <input type="text" class="form-control" placeholder="http://" name="linkedin_link" value="{{ get_setting('linkedin_link')}}">
                        </div>
                    </div>
                  </div>
                </div>

				<!-- Download App Link -->
				@if ((get_setting('vendor_system_activation') == 1) || addon_is_activated('delivery_boy'))
					<div class="card shadow-none bg-light">
						<div class="card-header">
							<h6 class="mb-0">{{ translate('Download App Link') }}</h6>
						</div>
						<div class="card-body">
							<!-- Seller App Link -->
							@if (get_setting('vendor_system_activation') == 1)
								<div class="form-group">
									<label>{{ translate('Seller App Link') }}</label>
									<div class="input-group form-group">
										<input type="hidden" name="types[]" value="seller_app_link">
										<input type="text" class="form-control" placeholder="http://" name="seller_app_link" value="{{ get_setting('seller_app_link')}}">
									</div>
								</div>
							@endif
							<!-- Delivery Boy App Link -->
							@if (addon_is_activated('delivery_boy'))
								<div class="form-group">
									<label>{{ translate('Delivery Boy App Link') }}</label>
									<div class="input-group form-group">
										<input type="hidden" name="types[]" value="delivery_boy_app_link">
										<input type="text" class="form-control" placeholder="http://" name="delivery_boy_app_link" value="{{ get_setting('delivery_boy_app_link')}}">
									</div>
								</div>
							@endif
						</div>
					</div>
				@endif

				<!-- Payment Methods Widget -->
                <div class="card shadow-none bg-light">
                  	<div class="card-header">
						<h6 class="mb-0">{{ translate('Payment Methods Widget ') }}</h6>
					</div>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-md-2 col-form-label">{{ translate('Show Payment Methods?') }}</label>
							<div class="col-md-9">
								<label class="aiz-switch aiz-switch-success mb-0">
									<input type="hidden" name="types[]" value="show_footer_payment">
									<input type="checkbox" name="show_footer_payment" @if( get_setting('show_footer_payment', 'on') == 'on') checked @endif>
									<span></span>
								</label>
							</div>
						</div>
						<div class="form-group">
							<label>{{ translate('Payment Methods') }}</label>
							<div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
								<div class="input-group-prepend">
									<div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
								</div>
								<div class="form-control file-amount">{{ translate('Choose File') }}</div>
								<input type="hidden" name="types[]" value="payment_method_images">
								<input type="hidden" name="payment_method_images" class="selected-files" value="{{ get_setting('payment_method_images')}}">
							</div>
							<div class="file-preview box sm">
							</div>
						</div>
					</div>
                </div>

				<!-- Update Button -->
                <div class="text-right">
                    <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
                </div>
            </div>
        </form>
	</div>
@endsection
