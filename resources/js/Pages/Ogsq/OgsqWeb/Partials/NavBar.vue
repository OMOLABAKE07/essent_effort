<template>
	<nav class="navbar navbar-expand-sm navbar-expand-md bg-white">
		<div class="container-fluid mr-4 ml-5">
			<inertia-link class="navbar-brand" :href="route('home')">
				<img src="/assets/images/ogsqimages/ogsq_logo.png" alt="GSQ Logo" height="50">
			</inertia-link>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
				aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse justify-content-end" id="navbarNav">
				<ul class="navbar-nav w-100 justify-content-between align-items-center" style="font-size: 16px;">
					<!-- Add an empty list item as a spacer -->
					<li class="nav-item spacer"></li>
					<li class="nav-item">
						<inertia-link class="nav-link fw-bold" :href="route('home')">Home</inertia-link>
					</li>
					<li class="nav-item">
						<inertia-link class="nav-link fw-bold" :href="route('about')">About</inertia-link>
					</li>
					<li class="nav-item">
						<inertia-link class="nav-link fw-bold" :href="route('tsp')">NSQ Training Centre</inertia-link>
					</li>
					<li class="nav-item">
						<a class="nav-link fw-bold" href="#">NSQ Assesment Centres</a>
					</li>
					<li class="nav-item">
						<inertia-link class="nav-link fw-bold"
							:href="route('certification')">Certifications</inertia-link>
					</li>
					<li class="nav-item">
						<inertia-link :href="route('log_in')"
							class="btn btn-success btn-lg px-4 fw-bold custom-login-btn">Login</inertia-link>
					</li>
				</ul>
			</div>
		</div>
	</nav>
</template>
<script>
export default {
	name: 'Navbar'
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Bellefair&family=Kumbh+Sans:wght@100..900&family=League+Spartan:wght@100..900&family=Manrope:wght@200..800&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
.navbar {
	padding: 1.6rem 0;
	box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
	position: sticky;
	top: 0;
	z-index: 1;
	background-color: white;
	font-family: 'poppins', Arial, Helvetica;
}

.navbar-brand {
	display: flex;
	align-items: center;
	gap: 0.7rem;
}

.brand-text {
	font-weight: bold;
	font-size: 1.5rem;
	color: #333;
}

.nav-link {
	color: #333;
	font-weight: 200;
	padding: 0.5rem 1rem;
	transition: color 0.3s ease;
}

.nav-link:hover {
	color: #28a745;
}

.btn-success {
	background-color: #28a745;
	border: none;
	font-weight: 500;
}

.btn-success:hover {
	background-color: #218838;
}

.nav-link.fw-bold,
.btn-success.fw-bold {
	font-weight: 500;
	padding: auto !important;
}

.custom-login-btn {
	font-size: 18px;
}

/* New styles for centering nav-links */
@media (min-width: 768px) {
	.navbar-collapse {
		flex-grow: 1;
	}

	.navbar-nav {
		display: flex;
		justify-content: center !important;
		/* Center the nav items */
	}

	.nav-item {
		margin: 0 10px;
		/* Add some margin between items for better spacing */
	}
}

@media (max-width: 991px) {
	.navbar-nav {
		padding: 1rem 0;
	}

	.nav-item {
		margin: 0.5rem 0;
	}

	.ms-3 {
		margin-left: 0 !important;
		margin-top: 1rem;
	}
}
</style>
