<template>
	<div>
		<VueElementLoading
			:active="loading"
			spinner="line-scale"
			color="var(--primary)"
		/>
		<div>
			<div
				class="certificate-container"
				v-for="student in students_data"
				:key="student.id"
			>
				<div class="certificate-header">
					<div class="certificate-title">
						FIRST SCHOOL LEAVING CERTIFICATE
					</div>
					<div class="certificate-subtitle">OGUN STATE, NIGERIA</div>
					<div class="text-center mb-4">
						<h1
							class="certificate-subtitle"
							style="font-weight: 900"
						>
							OGSME
						</h1>
					</div>
					<div class="certificate-id">
						<b>LIN:</b
						><strong class="text-dark">{{
							student?.user?.userid
						}}</strong>
					</div>
				</div>

				<div class="cert-header">
					<div class="photo-container bg-danger">
						<!-- Photo placeholder -->
						<img :src="student?.user?.image" alt="" />
					</div>
					<div class="certificate-text">This is to certify that</div>
					<div></div>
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

					<h3 class="completion-text">
						HAS SUCCESSFULLY COMPLETED THE SIX YEAR<br />
						PRIMARY EDUCATION PROGRAMME IN OGUN STATE
					</h3>

					<div class="mt-2" style="color: #3a5998; font-weight: 700">
						IN THE YEAR
						{{ admission?.session?.session_name.split("/")[0] }}
					</div>

					<div class="subjects-title">
						SUBJECTS OF CONTINUOUS ASSESSMENT
					</div>

					<div class="subjects-grid">
						<div class="subject">ENGLISH LANGUAGE</div>
						<div class="subject">ELEMENTARY SCIENCE</div>
						<div class="subject">MATHEMATICS</div>
						<div class="subject">YORUBA</div>
						<div class="subject">SOCIAL STUDIES</div>
					</div>
					<div class="subject mt-1">{{ student?.subject_name }}</div>

					<div class="certificate-footer mt-4">
						THIS CERTIFICATE OF COMPLETION IS HEREBY ISSUED BY
						THE<br />
						MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, OGUN
						STATE
					</div>

					<div class="my-3">this {{ certificateDate ? formatCertificateDate(certificateDate) : '26th day of July 2024' }}</div>
					<div class="row mt-4">
						<div class="col-4 mt-5">
							<div class="signature">
								<div class="signature-line mx-auto"></div>
								<div class="elegant-script">
									Signature and Stamp of the Headteacher
								</div>
							</div>
						</div>
						<!-- <div class="col-1"></div> -->
						<div class="col-4 mx-auto">
							<div class="qr-code">
								<img
									:src="`https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/api/verify_cert/${schoolId}&amp;size=100x100`"
									alt="img logo"
									height="150px"
									width="150px"
								/>
							</div>
						</div>
						<!-- <div class="col-1"></div> -->
						<div class="col-4 mt-5">
							<div class="signature-line mx-auto"></div>
							<div class="elegant-script">
								Signature of Director
							</div>
						</div>
					</div>
				</div>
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
					filters: {
						admission_id: this.admissionId,
						school_id: this.schoolId,
						user_id: this.userId,
						fetch_type: "non-paginated",
						printStatus: "notPrinted",
					},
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
					if (response.data.success) {
						this.certificateDate = response.data.certificate_date;
					}
				})
				.catch((err) => {
					console.error("Error fetching certificate date:", err);
					this.certificateDate = null;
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

			return ⁠ ${ day }${ ordinal(day) } day of ${ month } ${ year } ⁠;
		},

	},
	mounted() {
		this.getAllStudents();
	},
};
</script>
<style scoped>


.cert-header {
	display: flex;
	justify-content: space-between;
	width: 90%;
}

.certificate-container {
  position: relative;
  padding: 40px;
  height: 100%;
  z-index: 1;
}

.certificate-container::before {
  content: "";
  background-image: url("../../../../../../../../../public/assets/web_assets/img/OGUNSTATEGOVERNMENT.png") !important;
  background-repeat: repeat;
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
	margin-bottom: 20px;
}

.certificate-title {
	font-family: "Oswald", sans-serif;
	color: #3a5998;
	font-size: 24px;
	font-weight: bold;
	margin-bottom: 5px;
}

.certificate-subtitle {
	font-family: "Times New Roman", Georgia, serif;
	color: #3a5998;
	font-size: 20px;
	font-weight: 900 !important;
}
.certificate-id {
	position: absolute;
	top: 120px;
	right: 60px;
	font-size: 18px;
	color: #3a5998;
	font-weight: 700;
}
.photo-container {
	border: 2px solid #000;
	width: 100px;
	height: 120px;
	margin-right: 0px;
	background-color: #f0f0f0;
}

.photo-container img {
	width: 100%;
	height: 100%;
	object-fit: contain;
}

.certificate-body {
	text-align: center;
	margin: 20px 0;
	clear: both;
}

.student-name {
	font-family: "Oswald", sans-serif;
	font-size: 20px;
	margin: 0px 0;
	font-weight: bolder !important;
	color: #000;
	text-transform: uppercase;
}

.school-name {
	font-family: "Oswald", sans-serif;
	font-size: 22px;
	margin: 10px 0;
	font-weight: bolder !important;
	color: #000;
	text-transform: uppercase;
}

.certificate-text {
	font-family: "Great Vibes", cursive;
	font-size: 20px;
	margin: 20px 0 0px 0px;
	color: #3a5998;
	text-align: center;
	font-style: italic;
}

.completion-text {
	margin: 20px 0;
	font-size: 16px;
	font-weight: bolder !important;
	color: #3a5998;
}

.subjects-title {
	font-family: "Oswald", sans-serif;
	color: #3a5998;
	font-size: 22px;
	font-weight: 900;
	margin: 10px 0 10px;
	text-align: center;
}

.subjects-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 10px;
	margin: 0 auto;
	max-width: 80%;
	font-weight: 500;
}

.subject {
	text-align: center;
	color: #3a5998;
	font-weight: bold !important;
}

.certificate-footer {
	margin-top: 20px;
	text-align: center;
	font-size: 14px;
	color: #3a5998;
	font-weight: bolder !important;
}

.signature-line {
	width: 120px;
	border-top: 1px solid black;
	margin-bottom: 5px;
}

/* .qr-code {
	width: 120px;
	height: 120px;
	justify-content: center;
	align-items: center;
} */

/* .qr-code img {
	width: 100%;
	height: 100%;
	object-fit: contain;
} */

.elegant-script {
	font-family: "Brush Script MT", cursive;
	font-size: 10px;
	color: #3a5998;
}

.mt-3 {
	color: #3a5998;
	font-style: italic;
	font-weight: bolder;
}


@media screen and (max-width: 767px) {
	.cert-header {
		width: 85%;
	}
}

@media print {
	body {
		margin: 0 !important;
		padding: 0 !important;
	}
	.certificate-container img {
		margin: 0px !important;
		padding: 0 !important;
		page-break-before: always;
	}
}
</style>
