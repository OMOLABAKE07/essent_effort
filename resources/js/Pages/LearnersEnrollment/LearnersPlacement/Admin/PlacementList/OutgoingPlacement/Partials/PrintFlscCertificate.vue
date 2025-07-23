<template>
	<div>
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div>
			<div class="certificate-container" v-for="student in students_data" :key="student.id">

				<template v-if="student.is_paid = 1">
					<div class="certificate-header">
						<div class="certificate-title">
							FIRST SCHOOL LEAVING CERTIFICATE
						</div>
						<div class="certificate-subtitle">OGUN STATE, NIGERIA</div>
						<div class="text-center mb-4">
							<h1 class="certificate-subtitle" style="font-weight: 900; font-size: 25px;">
								OGMOEST
							</h1>
						</div>
						<div class="certificate-id">
							<strong>LIN:</strong>
							<b class="text-dark">{{
								student?.user?.userid
								}}</b>
						</div>
					</div>

					<div class="cert-header">
						<div class="photo-container bg-danger">
							<img :src="student?.user?.image" alt="" />
						</div>
						<div class="certificate-text">This is to certify that</div>
						<div class="">
							<div class="qr-code mt-2">
								<img :src="`https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/learners_enrollment/learner_placement/admin/process/verify-flsc-certificate/${admissionId}/${schoolId}/${student?.user?.id}?fetch_type=non-paginated&printStatus=notPrinted&size=100x100`"
									alt="QR Code" height="100px" width="100px" />
							</div>
						</div>
					</div>

					<div class="certificate-body">
						<div class="student-name">
							{{ student?.user?.lname }} {{ student?.user?.fname }}
							{{ student?.user?.mname }}
						</div>
						<div class="mt-2"><b>OF</b></div>
						<strong class="school-name">{{
							student?.school?.school_name
							}}</strong>

						<h3 class="completion-text" style="margin-top: 35px;">
							HAS SUCCESSFULLY COMPLETED THE SIX YEAR<br />
							PRIMARY EDUCATION PROGRAMME IN OGUN STATE.
						</h3>

						<div class="mt-2" style="color: #3a5998; font-weight: 700">
							IN THE YEAR <b>
								{{ admission?.session?.session_name.split("/")[0] }}
							</b>
						</div>

						<div class="subjects-title">
							SUBJECTS OF CONTINUOUS ASSESSMENT
						</div>

						<div class="subjects-grid">
							<div class="subject">ENGLISH LANGUAGE</div>
							<div class="subject">BASIC SCIENCE & TECHNOLOGY</div>
							<div class="subject">MATHEMATICS</div>
							<div class="subject">YORUBA</div>
							<div class="subject">NATIONAL VALUES EDUCATION</div>
							<div class="subject">PRE-VOCATIONAL STUDIES</div>
							<div class="subject">HISTORY</div>
							<div class="subject">CULTURAL AND CREATIVE ARTS</div>
							<div class="subjects">{{ student?.subject_name }}</div>

						</div>

						<div class="certificate-footer mt-4">
							THIS CERTIFICATE OF COMPLETION IS HEREBY ISSUED BY
							THE<br />
							MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, OGUN
							STATE
						</div>

						<!-- <div class="my-2">
						this {{ certificateDate.certificate_date | moment(" Do") }} <span>day of</span> {{
						certificateDate.certificate_date |
						moment("MMMM YYYY") }} 
					</div> -->

						<div class="mt-3 mb-3 text-center certificate-line">
							this
							<span class="underline px-4">{{ certificateDate.certificate_date | moment("Do")

								}}</span>
							day of
							<span class="underline px-4">{{ certificateDate.certificate_date | moment("MMMM")
								}}</span>
							<span class="underline px-4">{{ certificateDate.certificate_date | moment("YYYY") }}</span>
						</div>


						<div class="row" style="margin-top: 50px;">
							<div class="col-4">
								<div class="signature">

									<div class="signature-line mx-auto" style="width: 80px;">
										<img :src="certificateDate?.headteacher_signature" width="80" />
									</div>
									<div class="elegant-script">
										<b>HEADTEACHER</b>
									</div>
								</div>
							</div>
							<!-- <div class="col-3 mx-auto">
							<div class="qr-code">
								<img :src="`https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/learners_enrollment/learner_placement/admin/process/verify-flsc-certificate/${admissionId}/${schoolId}/${student?.user?.id}?fetch_type=non-paginated&printStatus=notPrinted&size=100x100`"
									alt="QR Code" height="100px" width="100px" />
							</div>
						</div> -->
							<div class="col-5" style="margin-top: -20px">
								<div class="signature-line mx-auto w-60">
									<img :src="certificateDate?.director_signature" width="80" />
								</div>
								<div class="elegant-script">
									<b>DIRECTOR OF EDUCATION</b>
								</div>
							</div>
						</div>
					</div>
				</template>
			</div>
		</div>
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
	props: ["admissionId", "schoolId", "userId"],
	components: {
		VueElementLoading,
	},
	data() {
		return {
			loading: false,
			students_data: {},
			admission: null,
			errorMessage: null,
			certificateDate: null,
		};
	},
	methods: {
		getAllStudents() {
			this.loading = true;
			this.loading_text = "Fetching Registered Students please wait...";
			let uri = this.route(
				"learners_enrollment.learner_placement.admin.process.get_eligible_learners_flsc"
			);

			return axios
				.post(uri, {
					admission_id: this.admissionId,
					school_id: this.schoolId,
					user_id: this.userId,
					fetch_type: "non-paginated",
					printStatus: "notPrinted",
				})
				.then((res) => {
					if (res.data.status) {
						this.errorMessage = null;
						this.students_data = res.data.data;
						this.admission = res.data.admission;
						this.fetchCertificateDate();
					}
				})
				.catch((err) => {
					console.error("Error fetching students:", err);
					this.errorMessage = "An error occurred while fetching data";
				})
				.finally(() => {
					this.loading = false;
					this.loading_text = "";
				});
		},
		fetchCertificateDate() {
			axios
				.get(`/get-certificate-date/${this.admissionId}`)
				.then((response) => {
					this.certificateDate = response.data;
				})
				.catch((err) => {
					console.error("Error fetching certificate date:", err);
				});
		},
		formatCertificateDate(date) {
			// Format the date as "this 26th day of July 2024"
			const d = new Date(date + "T00:00:00Z"); // Append UTC time to force UTC interpretation
			const day = d.getUTCDate(); // Use UTC date instead of local
			const month = d.toLocaleString("default", { month: "long", timeZone: "UTC" });
			const year = d.getUTCFullYear();

			// Add ordinal suffix (e.g., "st", "nd", "rd", "th")
			const ordinal = (day) => {
				if (day > 3 && day < 21) return "th";
				switch (day % 10) {
					case 1:
						return "st";
					case 2:
						return "nd";
					case 3:
						return "rd";
					default:
						return "th";
				}
			};

			return `this ${day}${ordinal(day)} day of ${month} ${year}`;
		},

	},
	mounted() {
		this.getAllStudents();
	},
};
</script>
<style scoped>
@page {
	size: A5;
	margin: 0;
}

.certificate-line .underline {
	display: inline-block;
	border-bottom: 1px solid #555;
	padding-left: 2rem;
	padding-right: 2rem;
	text-transform: uppercase;
}

.certificate-container {
	position: relative;
	/* width: 148mm;
  height: 210mm;  */
	/* padding: 10mm; */
	/* margin: 0 auto; */
	page-break-after: always;
	overflow: hidden;
	box-sizing: border-box;
}

.certificate-container::before {
	content: "";
	background-image: url("../../../../../../../../../public/assets/web_assets/img/OGUNSTATEGOVERNMENT.png") !important;
	background-repeat: no-repeat;
	background-size: cover;
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	filter: blur(0.5px);
	opacity: 0.4;
	z-index: -1;
}

.certificate-header {
	text-align: center;
	margin-bottom: 10px;
}

.certificate-title {
	font-family: "Times New Roman", Georgia, serif;
	color: #3a5998;
	font-size: 22px;
	font-weight: 900;
	margin-bottom: 2px;
}

.certificate-subtitle {
	font-family: "Times New Roman", Georgia, serif;
	color: #3a5998;
	font-size: 14px;
	font-weight: 900 !important;
}

.certificate-id {
	position: absolute;
	top: 125px;
	right: 40px;
	font-size: 18px;
	color: #3a5998;
	font-weight: 700;
}

.cert-header {
	display: flex;
	justify-content: space-between;
	width: 90%;
	margin: 0 auto;
}

.photo-container {
	border: 1px solid #000;
	width: 70px;
	height: 80px;
	margin-right: 0px;
	background-color: #f0f0f0;
}

.photo-container img {
	width: 100%;
	height: 100%;
	object-fit: contain;
}

.certificate-text {
	font-family: "Great Vibes", cursive;
	font-size: 16px;
	/* margin: 0px 40px 0px 0px; */
	margin-top: 10px;
	margin-right: 70px;
	color: #3a5998;
	text-align: center;

	font-style: italic;
}

.certificate-body {
	text-align: center;
	margin: 8px 0;
	clear: both;
}

.student-name {
	font-family: "Oswald", sans-serif;
	font-size: 16px;
	margin: 0px 0;
	font-weight: bolder !important;
	color: #000;
	text-transform: uppercase;
	border-bottom: 1px solid black;
	display: inline-block;
}

.school-name {
	font-family: "Oswald", sans-serif;
	font-size: 14px;
	margin: 4px 0;
	font-weight: bolder !important;
	color: #000;
	text-transform: uppercase;
	border-bottom: 1px solid black;
	display: inline-block;
}

.completion-text {
	font-family: "Times New Roman", Georgia, serif;
	margin: 10px 0;
	font-size: 12px;
	font-weight: bolder !important;
	color: #3a5998;
}

.subjects-title {
	font-family: "Oswald", sans-serif;
	color: #3a5998;
	font-size: 14px;
	font-weight: 900;
	margin: 8px 0;
	text-align: center;
}

.subjects-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 5px;
	justify-content: center;
	max-width: 100%;
	font-weight: 500;
	margin: 0 auto;
}

.subjects {
	color: #3a5998;
	font-size: 11px;
	font-weight: bold !important;
	/* margin-top: 8px; */
	margin-left: -30px;
	text-align: center;
}

.subject {
	color: #3a5998;
	font-weight: bold !important;
	text-align: left;
	font-size: 11px;
	margin-left: 30px;
}

.certificate-footer {
	font-family: "Times New Roman", Georgia, serif;
	margin-top: 10px;
	text-align: center;
	font-size: 11px;
	color: #3a5998;
	font-weight: bolder !important;
}

.signature-line {
	border-bottom: 1px solid black;
	margin-bottom: 8px;
	margin-top: 20px;
}

.qr-code {
	width: 65px;
	height: 65px;
	margin: 0 auto;
}

.qr-code img {
	width: 100%;
	height: 100%;
}

.elegant-script {
	/* font-family: "Brush Script MT", cursive; */
	font-size: 10px;
	color: #3a5998;
}

.row {
	display: flex;
	justify-content: space-between;
	width: 100%;
	margin-top: 25px;
}

.col-4 {
	width: 30%;
	text-align: center;
}

/* @media print {
	body {
		margin: 0 !important;
		padding: 0 !important;
	}

	.certificate-container {
		page-break-after: always;
		page-break-inside: avoid;
	}

} */
@media print {
	body {
		margin: 0 !important;
		padding: 0 !important;
		-webkit-print-color-adjust: exact !important;
		print-color-adjust: exact !important;
	}

	.certificate-container {
		width: 148mm;
		height: 210mm;
		page-break-after: always;
		page-break-inside: avoid;
		overflow: hidden;
		position: relative;
		box-sizing: border-box;
		padding: 10mm;
	}
}
</style>
