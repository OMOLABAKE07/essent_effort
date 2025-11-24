<template>
	<div class="page page-break container">
		<!-- Centered logos for page 2 -->
		<div class="page2-header-logos">
			<div class="logo-placeholder">
				<img
					src="../../../../../public/assets/web_assets/img/ogsq/ogsq.jpeg"
					alt="Logo 1"
					loading="lazy"
				/>
			</div>
		</div>

		<div class="page2-header">
			<h2>CREDIT AND UNIT SUMMARY</h2>
			<h3>
				{{ detail.registered_level }} IN <br />{{
					detail.qualification.qualification_name
				}}
			</h3>
		</div>

		<table>
			<thead>
				<tr>
					<th>Unit<br />Number</th>
					<th>Unit<br />Title</th>
					<th>Credit<br />Value</th>
				</tr>
			</thead>
			<tbody>
				<tr v-for="(unit, idx) in detail?.registered_units" :key="idx">
					<td>{{ idx + 1 }}</td>
					<td>
						{{ unit.unit_name }}
					</td>
					<td>{{ unit?.credit }}</td>
				</tr>
			</tbody>
		</table>

		<!-- <div class="barcode-section">
			<div class="barcode-placeholder">BARCODE PLACEHOLDER</div>
			<div class="barcode-number">QAA/1334/GMT</div>
		</div> -->

		<div class="training-box">
			<div class="training-label">TRAINING INSTITUTION:</div>
			<div class="training-details">
				{{
					detail.registration.organization.org_name
				}}&nbsp;&nbsp;&nbsp;&nbsp;{{
					detail.registration.organization.center_number
				}}
			</div>
		</div>
	</div>
</template>
<script>
export default {
	data() {
		return {
			detail: this.$page.props.data,
		};
	},
};
</script>
<style scoped>
.page-break {
	page-break-before: always;
}

.page2-header {
	text-align: center;
	margin-top: 35px;
	margin-bottom: 25px;
}

.page2-header h2 {
	font-size: 18px;
	font-weight: 700;
	font-style: italic;
	margin: 0 0 15px;
}

.page2-header h3 {
	font-size: 13px;
	margin: 4px 0;
	font-weight: 300;
}
/* Page 2 logos centering */
.page2-header-logos {
	display: flex;
	justify-content: center;
	align-items: center;
	gap: 15px;
	margin-bottom: 10px;
}

.page2-header-logos .logo-placeholder {
	width: 50px;
	height: 50px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 8px;
	color: #999;
	background: #fafafa;
	overflow: hidden;
	box-sizing: border-box;
}

.page2-header-logos .logo-placeholder img {
	width: 100%;
	height: 100%;
	object-fit: contain;
}

.page2-header-logos-text {
	font-size: 7px;
	margin-top: 2px;
	text-align: center;
	line-height: 1;
	font-weight: 600;
}

/* Table */
table {
	width: 80%;
	margin: 20px auto;
	border-collapse: collapse;
	border: 1.5px solid #000;
	font-weight: 700;
}

th,
td {
	border: none;
	padding: 10px;
	font-size: 12px;
	text-align: left;
}

th {
	font-weight: bold;
}
tbody tr {
	border-bottom: 1.5px solid #000;
}
thead tr {
	border-bottom: 1.5px solid #000;
}
/* Barcode section */
.barcode-section {
	text-align: center;
	margin: 30px 0 15px;
}

.barcode-placeholder {
	width: 280px;
	height: 45px;
	border: 2px dashed #999;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 0 auto 8px;
	font-size: 10px;
	color: #999;
	background: #f9f9f9;
}

.barcode-number {
	font-size: 12px;
	font-weight: bold;
	margin-top: 4px;
}

/* Training institution box */
.training-box {
	text-align: center;
}

.training-label {
	font-size: 11px;
	font-weight: 500;
}

.training-details {
	/* border: 1px solid #000; */
	padding: 8px;
	margin: 1px auto;
	width: 80%;
	font-weight: 800;
	font-size: 12px;
}
</style>
