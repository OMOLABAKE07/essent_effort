<template>
	<footer class="footer mt-auto py-4">
		<div class="container p-2">
			<div class="row align-items-center">
				<!-- Logo and Description -->
				<div class="col-md-8">
					<div class="align-items-center mb-3">
						<img src="/assets/images/ogsqimages/ogsq_logo.png" alt="GSQ Logo" height="60" class="me-3">
						<div class="mt-2" style="font-weight: 700;">
							<h5 class="mb-1 text-dark">Ogun State Skills Qualification</h5>
							<p class="mb-0 text-dark">Equipping you with Skills for the Future</p>
						</div>
					</div>
				</div>

				<!-- Address and Contact -->
				<div class="col-md-4 ">
					<div class="address-block">
						<h5 class="fw-bold">Address</h5>
						<p class="mb-1" style="font-weight: 600; font-size: 15px;">Ministry of Education, Science and
							Technology,</p>
						<p class="mb-2" style="font-weight: 600; font-size: 16px;">Governor's Office, Oke Mosan,
							Abeokuta.</p>
						<a class="text-success text-decoration-none" style="font-weight: 500; font-size: 14px;">
							moest@ogunstate.gov.ng
						</a>
					</div>
					<div class="powered-by mt-3">
						<div class="d-flex align-items-center justify-content">
							<span class="me-2 text-dark" style="font-weight: 700;">Powered by</span>
							<img src=" /assets/images/ogsqimages/Ogun_1.png" alt="GSERA Logo" width="2">
							<h1 class="ms-1 sera" style="font-weight: 700;">GSERA</h1>

						</div>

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
@import url('https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Bellefair&family=Kumbh+Sans:wght@100..900&family=League+Spartan:wght@100..900&family=Manrope:wght@200..800&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

.footer {
	background: linear-gradient(to bottom, #EEFCF1, 90%, #0C8127);
}

.container {
	height: 250px;
	width: 90%;
	margin: 0 auto;

}

.sera {
	font-size: 42px;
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

@media (max-width: 768px) {
	.col-md-6 {
		text-align: center !important;
		margin-bottom: 1rem;
	}

	.powered-by {
		margin-top: 1.5rem;
	}

	.container {
		height: auto;
	}
}
</style>
