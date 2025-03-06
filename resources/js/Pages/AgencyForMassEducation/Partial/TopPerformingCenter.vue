<template>
	<div class="main-card mb-3 card">
		<div class="card-header">
			<h5 class="card-title mb-0">Top Performing Centres</h5>

			<div class="input-group mb-3 col-4 mt-3 ml-4">
				<div class="input-group-prepend">
					<label class="input-group-text" for="inputGroupSelect01">Centre Type</label>
				</div>
				<select class="custom-select" v-model="selectedCentreType">
					<option selected>Choose...</option>
					<option v-for="type in centreTypes" :key="type" :value="type">{{ type }}</option>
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
					<tr v-for="(centre, index) in topCentres" :key="centre.id">
						<td>{{ index + 1 }}</td>
						<td>{{ centre.name }}</td>
						<td>{{ centre.enrolment }}</td>
						<td>{{ centre.graduation_rate }}%</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</template>

<script>
export default {
	data() {
		return {
			selectedCentreType: '', // Default to empty
			centreTypes: ['Literacy', 'Community', 'Vocational'], // Dummy centre types
			topCentres: [
				{ id: 1, name: 'Ijebu-Ode Literacy Centre', enrolment: 50, graduation_rate: 90 },
				{ id: 2, name: 'Yewa Community Centre', enrolment: 60, graduation_rate: 85 },
				{ id: 3, name: 'Shagamu Vocational Centre', enrolment: 40, graduation_rate: 78 },
				{ id: 4, name: 'Sango Training Centre', enrolment: 70, graduation_rate: 88 }
			]
		};
	}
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
