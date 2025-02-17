<template>
	<footer class="footer mt-auto py-4">
		<div class="container-fluid d-flex">
			<div class="row align-items-center">
				<!-- Logo and Description -->
				<div class="col-md-8">
					<div class="d-flex align-items-center mb-3">
						<img src="/assets/images/ogsqimages/ogsq_logo.png" alt="GSQ Logo" width="20" class="me-3">
						<div class="mt-2">
							<h5 class="mb-1 text-dark">Ogun State Skills Qualification</h5>
							<p class="mb-0 text-dark">Equipping you with Skills for the Future</p>
						</div>
					</div>
				</div>

				<!-- Address and Contact -->
				<div class="col-md-4 text-md-end text-center">
					<div class="address-block">
						<h5 class="fw-bold">Address</h5>
						<p class="mb-1 fw-bold">Ministry of Education, Science and Technology,</p>
						<p class="mb-2 fw-bold">Governor's Office, Oke Mosan, Abeokuta.</p>
						<a class="text-success text-decoration-none">moest@ogunstate.gov.ng</a>
					</div>
					<div
						class="powered-by mt-3 d-flex align-items-center justify-content-md-end justify-content-center">
						<span class="fw-bold text-dark" style="font-weight: 500;">Powered by</span>
						<!-- <img src="/assets/images/ogsqimages/Ogun_1.png" alt="GSERA Logo" height="50" width="40"> -->
						<h1 class="fw-bold sera">OGSERA</h1>
					</div>
				</div>
			</div>
		</div>
	</footer>
</template>

<script>
export default {
	name: 'Footer'
}
</script>

<style scoped>
.footer {
	background: linear-gradient(to bottom, #EEFCF1, 90%, #0C8127);
}

/* .container {
	height: 250px;
	width: 90%;
	margin: 0 auto;
} */

.sera {
	font-size: 50px;
	font-weight: 600;
}

.address-block {
	color: #333;
}

.address-block h5 {
	color: #000;
	font-weight: 600;
}

.address-block p {
	font-size: 0.95rem;
	line-height: 1.4;
}

.powered-by {
	font-size: 18px;
}

@media (max-width: 767px) {
	.footer {
		padding: 20px 0 !important;
	}

	.container {
		height: auto;
		width: 95%;
		padding: 0 15px !important;
	}

	.row {
		flex-direction: column;
		text-align: center;
	}

	.col-md-8 {
		margin-bottom: 20px;
	}

	.col-md-8 img {
		height: 50px;
		margin-bottom: 10px;
	}

	.col-md-8 h5 {
		font-size: 1rem;
		margin-bottom: 0.5rem;
	}

	.col-md-8 p {
		font-size: 0.875rem;
	}

	.col-md-4 {
		text-align: center;
	}

	.address-block h5 {
		font-size: 1rem;
	}

	.address-block p {
		font-size: 0.75rem;
		line-height: 1.3;
		margin-bottom: 0.5rem;
	}

	.powered-by {
		margin: 0 auto;
		font-size: 0.875rem;
		width: 60%;
	}

	.powered-by img {
		height: 30px;
	}

	.sera {
		font-size: 1.5rem;
		margin-left: 0.25rem !important;
	}
}
</style>
