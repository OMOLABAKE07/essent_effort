<template>
	<div class="main-card mb-3 card">
		<div class="card-header">
			<h5 class="card-title mb-0">Top Performing Centres</h5>

			<!-- Dropdown to Select Center Type -->
			<div class="input-group mb-3 col-6 mt-3 ml-4">
				<div class="input-group-prepend">
					<label class="input-group-text">Centre Type</label>
				</div>
				<select class="custom-select" v-model="selectedCenter" @change="filterCenters">
					<option value="">Choose Center Type</option>
					<option v-for="center in center_types" :key="center.center_type_id" :value="center.center_type_id">
						{{ center.name }} Center
					</option>
				</select>
			</div>
		</div>

		<div class="card-body">
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						<th>S/N</th>
						<th>Centre Name</th>
						<th>Enrolment</th>
						<th>Graduated</th>
					</tr>
				</thead>
				<tbody>
					<tr v-for="(center, index) in filteredCenters" :key="center.center_id">
						<td>{{ index + 1 }}</td>
						<td>{{ center.center_name }}</td>
						<td>{{ center.total_students }}</td>
						<td>20%</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</template>
s

<script>
export default {
	data() {
		return {
			selectedCenter: "",
			centerData: [],
			center_types: [],
			totalStudents: 0,
			graduatedStudents: 0,
			filteredCenters: [],


		};
	},
	methods:{
		getAllCenterTypes() {
    this.loading = true;
    return axios.get(route("ame.center.get_center_types"))
        .then((res) => {
            this.center_types = res.data.data || [];
        })
        .catch((error) => {
            console.error('Error fetching center types:', error);
            this.center_types = [];
        })
        .finally(() => {
            this.loading = false;
        });
},
async fetchCenterDetails() {
			try {
				const res = await axios.get(route("ame.center_student_overview"));
				this.centerData = res.data;
				this.filterCenters();
			} catch (error) {
				console.error("Error fetching analytics data:", error);
			}
		},
		filterCenters() {
			if (!this.selectedCenter) {
				this.filteredCenters = this.centerData.flatMap(ct => ct.centers);
			} else {
				const selectedType = this.centerData.find(ct => ct.center_type_id == this.selectedCenter);
				this.filteredCenters = selectedType ? selectedType.centers : [];
			}
		},

	},
	mounted() {
		this.selectedCenter = "";
		this.getAllCenterTypes();
		this.fetchCenterDetails();
	},
};
</script>

<style scoped>
.card-header {
	background-color: #f8f9fa;
	border-bottom: 1px solid #dee2e6;
}


.form-control-sm {
	width: 150px;
	height: 30px;
	font-size: 0.875rem;
}

.table {
	margin-bottom: 0;
}

.table th {
	font-weight: 600;
	color: #6c757d;
	background-color: #f8f9fa;
	border-bottom: 2px solid #dee2e6;
}

.table td {
	vertical-align: middle;
	border-top: 1px solid #dee2e6;
}

.table-striped tbody tr:nth-of-type(odd) {
	background-color: rgba(0, 0, 0, 0.05);
}

.table-hover tbody tr:hover {
	background-color: rgba(0, 0, 0, 0.075);
}
</style>
