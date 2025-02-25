<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
	<link href="{{ mix('/css/app.css') }}" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

	<link
		href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
		rel="stylesheet" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@latest/css/materialdesignicons.min.css">
	<script src="https://use.fontawesome.com/9a9605d31f.js"></script>
	<meta name="csrf-token" content="{{ csrf_token() }}">
	@routes
	<script src="{{ mix('/js/app.js') }}" defer></script>
	<script src="{{env('AUTO_CREDIT_URL', 'https://live.creditpay.ng/js/creditpaylive.js')}}"></script>
	<script src="https://live.skoolpay.ng/inline-js/skoolpay.js"></script>
	<script src="{{ asset('/ckeditor/ckeditor.js') }}"></script>
</head>

<body>
	@inertia

	<!-- jQuery library -->
	<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
	{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}

	<!-- Popper JS -->
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
	{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script> --}}
</body>

</html>
