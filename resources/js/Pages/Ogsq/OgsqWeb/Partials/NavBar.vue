<template>
	<nav class="navbar navbar-expand-lg bg-white">
		<div class="container-fluid d-flex justify-content-between align-items-center">
			<inertia-link class="navbar-brand" :href="route('home')">
				<img src="/assets/images/ogsqimages/ogsq_logo.png" alt="GSQ Logo" height="50">
			</inertia-link>
			<button class="navbar-toggler" type="button" @click="toggleNavbar">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse justify-content-end" :class="{ show: isNavbarOpen }" id="navbarNav">
				<ul class="navbar-nav ms-auto align-items-center">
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
						<a class="nav-link" href="#">Awarding Bodies</a>
					</li>
					<li class="nav-item">
						<inertia-link class="nav-link fw-bold"
							:href="route('certification')">Certifications</inertia-link>
					</li>
					<li class="nav-item ms-3">
						<inertia-link :href="route('log_in')"
							class="btn btn-success btn-lg pl-lg-4 fw-bold custom-login-btn">Login</inertia-link>
					</li>
				</ul>
			</div>
		</div>
	</nav>
</template>

<script>
export default {
	name: "Navbar",
	data() {
		return {
			isNavbarOpen: false,
		};
	},
	methods: {
		toggleNavbar() {
			this.isNavbarOpen = !this.isNavbarOpen;
		},
	},
};
</script>

<style scoped>
.navbar {
	padding: 0.5rem 1rem;
	box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
	position: sticky;
	top: 0;
	z-index: 1000;
	background-color: white;
}

.navbar-brand {
	display: flex;
	align-items: center;
	gap: 0.5rem;
}
.navbar-brand img {
	height: 60px;
}
.brand-text {
	font-weight: bold;
	font-size: 1.5rem;
	color: #333;
}

.nav-link {
	color: #333;
	font-weight: 500;
	font-size: 20px;
	padding: 0.5rem 1rem;
	transition: color 0.3s ease;
}

.custom-login-btn {
	font-size: 20px;
	font-weight: 500;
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
