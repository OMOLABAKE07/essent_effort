<template>
	<div class="main-card card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-body">
			<div class="row">
				<div class="col-md-12 mb-3 text-center">
					<h4>Student Profile</h4>
					<hr>
				</div>
				<div class="col-md-12 mb-3">
					<div class="d-flex justify-content-center">
						<img :src="studentData.head.image" alt="Student Image" class="profile-image"
							style="max-width: 150px; max-height: 150px; border-radius: 50%;">
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>First Name:</strong> {{ studentData.head.firstName }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Last Name:</strong> {{ studentData.head.lastName }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>State of Origin:</strong> {{ studentData.head.stateOfOrigin }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>ID Number:</strong> {{ studentData.head.idNumber }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Gender:</strong> {{ studentData.gender }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Programme:</strong> {{ studentData.programme }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Level:</strong> {{ studentData.level }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Status:</strong>
						<span :class="{
							'badge badge-success': studentData.status.toLowerCase() === 'active',
							'badge badge-danger': studentData.status.toLowerCase() === 'inactive'
						}">
							{{ studentData.status }}
						</span>
					</div>
				</div>
				<div class="col-md-12 mb-3">
					<h6>Centre Details</h6>
					<hr>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Type:</strong> {{ studentData.centre.type }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Local Government:</strong> {{ studentData.centre.localGovernment }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Centre Name:</strong> {{ studentData.centre.name }}
					</div>
				</div>
				<div class="col-md-6 mb-3">
					<div class="profile-item">
						<strong>Centre Code:</strong> {{ studentData.centre.code }}
					</div>
				</div>
				<div class="col-md-12 mb-3">
					<div class="d-flex justify-content-center">
						<img :src="studentData.centre.image" alt="Centre Image" class="profile-image"
							style="max-width: 150px; max-height: 150px;">
					</div>
				</div>
				<div class="col-md-12 text-center">
					<button class="btn btn-secondary" @click="closeModal">Close</button>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

export default {
	props: {
		my_modal: Object,
		studentData: {
			type: Object,
			required: true,
			default: () => ({
				id: null,
				head: {
					firstName: '',
					lastName: '',
					stateOfOrigin: '',
					image: '',
					idNumber: ''
				},
				gender: '',
				centre: {
					type: '',
					localGovernment: '',
					name: '',
					code: '',
					image: ''
				},
				programme: '',
				level: '',
				status: 'Active'
			})
		}
	},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
	},
	data() {
		return {
			loading: false
		};
	},
	methods: {
		closeModal() {
			this.my_modal.hide("view-student");
		}
	}
};
</script>

<style scoped>
.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}

.btn-secondary {
	background-color: #6c757d !important;
	border-color: #6c757d !important;
	color: white;
}

.profile-item {
	padding: 10px;
	border-bottom: 1px solid #eee;
}

.profile-image {
	border: 2px solid #ddd;
	padding: 5px;
}

h6 {
	font-weight: bold;
	margin-bottom: 10px;
}

.badge-success {
	background-color: #28a745 !important;
}

.badge-danger {
	background-color: #dc3545 !important;
}
</style>
