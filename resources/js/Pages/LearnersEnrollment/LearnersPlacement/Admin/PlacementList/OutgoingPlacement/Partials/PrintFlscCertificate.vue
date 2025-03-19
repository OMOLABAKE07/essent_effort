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
                        <strong>LIN:</strong
                        >
                        <b class="text-dark">{{
                            student?.user?.userid
                        }}</b>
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
                        IN THE YEAR <b style="border-bottom: 1px dotted black;">
							{{ admission?.session?.session_name.split("/")[0] }}
						</b>
                    </div>

                    <div class="subjects-title">
                        SUBJECTS OF CONTINUOUS ASSESSMENT
                    </div>

                    <div class="subjects-grid mx-auto">
                        <div class="subject">ENGLISH LANGUAGE</div>
                        <div class="subject">ELEMENTARY SCIENCE</div>
                        <div class="subject">MATHEMATICS</div>
                        <div class="subject">YORUBA</div>
                        <div class="subject">SOCIAL STUDIES</div>
                    </div>
                    <div class="subject mt-1 text-center">{{ student?.subject_name }}</div>

                    <div class="certificate-footer mt-4">
                        THIS CERTIFICATE OF COMPLETION IS HEREBY ISSUED BY
                        THE<br />
                        MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, OGUN
                        STATE
                    </div>

                    <div class="my-2">this <b style="border-bottom: 1px dotted black;">26th</b> day of  <b style="border-bottom: 1px dotted black;">July 2024</b></div>
                    <div class="row mt-2">
                        <div class="col-4 mt-2">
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
                                    height="100px"
                                    width="95px"
                                />
                            </div>
                        </div>
                        <!-- <div class="col-1"></div> -->
                        <div class="col-4 mt-4">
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
    },
    mounted() {
        this.getAllStudents();
    },
};
</script>
<style scoped>

/* A5 paper size styling */
@page {
  size: A5;
  margin: 0;
}

.certificate-container {
  position: relative;
  width: 148mm; /* A5 width */
  height: 210mm; /* A5 height */
  padding: 10mm;
  margin: 0 auto;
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
  font-family: "Oswald", sans-serif;
  color: #3a5998;
  font-size: 16px;
  font-weight: bold;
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
  top: 120px;
  right: 60px;
  font-size: 12px;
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
  margin: 10px 0 0px 0px;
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
  font-family: Arial, sans-serif;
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
  max-width: 90%;
  font-weight: 500;
  margin: 0 auto;
}

.subject {
  color: #3a5998;
  font-weight: bold !important;
  text-align: left;
  font-size: 11px;
}

.certificate-footer {
  margin-top: 10px;
  text-align: center;
  font-size: 11px;
  color: #3a5998;
  font-weight: bolder !important;
}

.signature-line {
  width: 80px;
  border-top: 1px solid black;
  margin-bottom: 3px;
  margin-top: 25px;
}

.qr-code {
  width: 80px;
  height: 80px;
  margin: 0 auto;
}

.qr-code img {
  width: 100%;
  height: 100%;
}

.elegant-script {
  font-family: "Brush Script MT", cursive;
  font-size: 9px;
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

/* Print-specific styles */
@media print {
  body {
    margin: 0 !important;
    padding: 0 !important;
  }
  
  .certificate-container {
    page-break-after: always;
    page-break-inside: avoid;
  }
  
  /* Hide any navigation or UI elements you don't want printed */
  /* nav, header, footer, .navigation, .sidebar {
    display: none;
  } */
}
</style>

