@extends('backend.layouts.app')

@section('content')
@include('backend.inc.page_header', [
    'title'  => translate('Upload New File'),
    'crumbs' => [
        translate('Files & Reports') => null,
        translate('Uploaded Files') => route('uploaded-files.index'),
    ],
])
<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{translate('Drag & drop your files')}}</h5>
    </div>
    <div class="card-body">
    	<div id="aiz-upload-files" class="h-420px" style="min-height: 65vh">
    		
    	</div>
    </div>
</div>
@endsection

@section('script')
	<script type="text/javascript">
		$(document).ready(function() {
			AIZ.plugins.aizUppy();
		});
	</script>
@endsection