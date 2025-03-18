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
						{{ student?.user?.lname }}, {{ student?.user?.fname }}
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
						IN THE YEAR {{ admission?.session?.session_name }}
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

					<div class="my-3">this 26th day of July 2024</div>
					<div class="row mt-4">
						<div class="col-4">
							<div class="qr-code">
								<img
									:src="`https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/api/verify_cert/${schoolId}&amp;size=100x100`"
									alt="img logo"
									height="200px"
									width="200px"
								/>
							</div>
						</div>
						<div class="col-4 mt-3" >
							<div class="signature">
								<div class="signature-line mx-auto"></div>
								<div class="elegant-script">
									Signature and Stamp of the Headteacher
								</div>
							</div>
						</div>
						<div
							class="col-3 mt-5 "
						>
							<div class="signature-line mx-auto"></div>
							<div class="elegant-script">
								Signature of Director
							</div>
						</div>
						<div class="col-1"></div>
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
			printedIds: []
		}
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

						this.printedIds = res.data.data.map(item => item.user_id);
						this.setStudentsCertificateToPrinted(this.printedIds)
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

		setStudentsCertificateToPrinted(printedCertificates)
		{
			axios.post(this.route("learners_enrollment.learner_placement.admin.process.print"), printedCertificates)
				.then(res => {})
				.catch((error) => console.log(error))
		}
	},
	mounted() {
		this.getAllStudents();
	},
};
</script>
<style scoped>
body {
	font-family: "Times New Roman", Times, serif;
	background-color: #f9f9f9;
	color: #333;
	/* height: 1400px; */
}

.cert-header {
	display: flex;
	justify-content: space-between;
	width: 90%;
}

.certificate-container {
	/* max-width: 800px; */
	margin: 30px auto;
	background-color: #fff;
	padding: 20px;
	/* border: 2px solid #ddd; */
	/* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
	position: relative;
	/* height: 1050px; */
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
	/* margin-bottom: 10px; */
}
.certificate-id {
	position: absolute;
	top: 120px;
	right: 60px;
	font-size: 18px;
	color: #3a5998;
}
.photo-container {
	border: 2px solid #000;
	width: 100px;
	height: 120px;
	margin-right: 0px;
	/* float: left; */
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
	/* font-family: Arial, "Helvetica Neue", Helvetica, sans-serif; */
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
	/* font-family: sans-serif; */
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
	/* font-family: Arial, sans-serif; */
	font-family: "Oswald", sans-serif;
	color: #3a5998;
	font-size: 22px;
	font-weight: 900;
	margin: 10px 0 10px;
	text-align: center;
	/* text-shadow: 1px 1px 2px rgb(20, 167, 235); */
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
	/* font-family: "Bebas Neue", sans-serif; */
	margin-top: 20px;
	text-align: center;
	font-size: 14px;
	color: #3a5998;
	font-weight: bolder !important;
}

/* .signature {
	text-align: center;
	width: 200px;
	font-style: italic;
	font-size: xx-small !important;
	margin-left: -380px;
	margin-top: -50px;
} */

.signature-line {
	width: 120px;
	border-top: 1px solid black;
	margin-bottom: 5px;
	margin: auto ;
}

.qr-code {
	width: 120px;
	height: 120px;
	/* margin-top: 10px; */
	/* float: left; */
	/* display: flex; */
	justify-content: center;
	align-items: center;
}

.qr-code img {
	width: 100%;
	height: 100%;
	object-fit: contain;
}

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

/* .direct {
	position: absolute;
	top: 940px;
	bottom: 30px;
	right: 10px;
	width: 200px;
	font-style: italic;
	text-align: center;
	margin-top: 100px !important;
} */

@media screen and (max-width: 767px) {
	.cert-header {
		width: 85%;
	}
}
</style>
