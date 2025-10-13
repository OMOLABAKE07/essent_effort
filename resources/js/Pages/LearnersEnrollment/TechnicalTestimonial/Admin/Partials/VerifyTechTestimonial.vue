<template>
    <div>
        <div class="certificate-container" v-for="student in students" :key="student.id">
            <div class="outer-border">
                <div class="inner-border">
                    <!-- Header Section -->
                    <div class="header-section">
                        <div class="">
                            <div class="logo-container circle-logo left-logo">
                                <img :src="OGST" alt="OGST Logo">
                            </div>
                        </div>
                        <div class="">
                            <div class="header-text">
                                <div>
                                    <h1 class="board-title"> <strong>OGUN STATE TECHNICAL AND VOCATIONAL<br>EDUCATION
                                            BOARD
                                            (OGSTVEB)</strong></h1>
                                </div>
                                <div>
                                    <p class="ministry-text">
                                        <b>Ministry of Education, Science and Technology,
                                            <br>

                                            Abeokuta, Ogun State.
                                        </b>
                                    </p>

                                </div>
                               
                            </div>
                        </div>
                        <div class="">
                            <div class="logo-container circle-logo right-logo">
                                <img :src="vocationalLogo" alt="Vocational Logo">
                            </div>
                             <div class="serial-number">
                                    {{ student?.user?.userid }}
                                </div>
                        </div>
                    </div>
                    <div class="institution-name">
                        <h2><b>GOVERNMENT TECHNICAL AND VOCATIONAL COLLEGE</b></h2>
                    </div>
                    <div class="horizontal-line"></div>

                    <!-- Testimonial Title -->
                    <div class="d-flex align-items-center mt-2 mb-3" style="gap: 0;">
                        <div class="studentImg my-3">
                            <img :src="student?.user?.image" style="width: 110px !important;" class="rounnded" alt="">
                        </div>
                        <div class="testimonial-title">
                            <h1 class="testimonial-pink">Testimonial</h1>
                        </div>
                    </div>

                    <!-- Certificate Body -->
                    <div class="certificate-body">
                        <div class="certificate-line italic-details script-font mb-4">
                            <span>This is to certify that</span>
                            <div class="underline-long">
                                <span class="pl-5">
                                    {{ student?.user?.lname }} {{
                                    student?.user?.fname }}
                                    {{ student?.user?.mname }}
                                </span>
                            </div>

                        </div>
                        <div class="certificate-line italic-details script-font">
                            <span>has completed a three years course of Instruction this day</span>
                            <div class="underline-short">
                                <span class="pl-3">
                                    {{ testimonialDate.testimonial_date | moment("Do") }} of {{
                                    testimonialDate.testimonial_date | moment("MMMM YYYY") }}
                                </span>
                            </div>
                        </div>
                        <div class="certificate-line italic-details script-font">
                            <span>in</span>
                            <div class="underline-medium">
                                <span class="pl-2">
                                    <!-- {{ student?.school_name }} -->
                                    Electrical Power Systems

                                </span>
                            </div>

                            <span>at this Institution</span>
                        </div>
                        <div class="certificate-details italic-details text-center">
                            <p>The syllabus followed, covered the National Technical Certificate (NTC),</p>
                            <p>National Business Certificate (NBC):</p>
                            <p>End of Course Certificate and</p>
                            <p>Federal Ministry of Labour Trade Tests Grades III and II</p>
                        </div>
                    </div>
                    <div style="margin-top: 90px;">

                        <div class="certificate-line-comment comment script-font mb-2">
                            <span>Academic Ability:</span>
                            <template>
                                <div class="underline-performance pl-1">
                                    <span>{{ student?.academic_ability }}</span>
                                </div>
                            </template>

                        </div>
                        <div class="certificate-line-comment comment script-font">
                            <span>Conduct:</span>
                            <template>
                                <div class="underline-performance pl-1">
                                    <span class="pl-2">{{ student?.conduct }}</span>
                                </div>
                            </template>

                        </div>
                    </div>
                    <!-- Footer Section -->
                    <div class="footer-section ">
                        <div class="signature-section ">
                            <div class="signature-line">
                                <img :src="testimonialDate?.executive_signature" width="100" alt="">
                            </div>
                            <p class="signature-title">EXECUTIVE SECRETARY</p>
                            <p class="signature-subtitle">Ogun State Technical And Vocational Education Board</p>
                        </div>
                        <div class="qr-code-section">
                            <div class="qr-code mx-2">
                                <img :src="`https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/learners_enrollment/technical/admin/verify-tech-testimonial/${session_term_id}/${schoolId}/${student?.user?.id}?fetch_type=non-paginated&printStatus=notPrinted&size=100x100`"
                                    alt="img logo" height="100px" width="95px" />
                            </div>
                        </div>
                        <div class="signature-section ">
                            <!-- <div class="signature-line">
                                <img :src="testimonialDate?.principal_signature" width="100" alt="">
                            </div> -->
                            <p class="signature-title">PRINCIPAL</p>
                            <p class="signature-subtitle">Government Science and Technical College</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'OGSTVEBCertificate',
    data() {
        return {
            OGST: "/images/OGST.jpeg",
            vocationalLogo: "/images/Ogun-State-Technical-and-Vocational-Education-Board-OGSTVEB.jpg",
            student: "/images/front-view-covid19-concept-school 1.png",
            qrCode: "/images/qr-code-bc94057f452f4806af70fd34540f72ad.png",

            testimonialDate: null,
            students:{}

        };
    },
    props: ["session_term_id", "schoolId", "userId"],

    mounted() {
        this.getAllTechnicalStudents()
        this.fetchCertificateDate()
    },
    methods: {
        
        getAllTechnicalStudents() {
            this.importLoading = true;
            this.error = null;
            const payload = {
                sessTermId: this.session_term_id,
                school_id: this.schoolId,
                user_id: this.userId,
                fetch_type: "non-paginated",
                printStatus: "notPrinted",
            }

            axios
                .post(
                    route('learners_enrollment.technical.admin.get_eligible_learners_technical', { filters: payload })
                )
                .then((res) => {
                    if (res.data.status) {
                        this.students = res.data.data;
                        this.fetchCertificateDate();
                    }
                })
                .catch((err) => {
                    this.error = 'Failed to fetch technical students. Please try again later.';
                })
                .finally(() => {
                    this.importLoading = false;
                });
        },
        fetchCertificateDate() {
            axios
                .get(`/get-testimonial-date/${this.session_term_id}`
                )
                .then((response) => {
                    this.testimonialDate = response.data;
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
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Pacifico&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.certificate-container {
    background-color: white;
    aspect-ratio: 8.5/11 !important;
    padding: 20px !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    font-family: 'Libre Baskerville', 'Times New Roman', serif !important;
    position: relative !important;
}

.outer-border {
    border: 3px solid #000;
    height: 100%;
    /* padding: 15px; */
}

.inner-border {
    border: 1px solid #000;
    height: 100%;
    padding: 15px;
    display: flex;
    flex-direction: column;
    position: relative;
}

.header-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    /* width: 100%; */
    margin-bottom: 0;
    /* gap: 20px; */
}

.logo-container {
    width: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.circle-logo img {
    width: 90px;
    height: 90px;
    object-fit: contain;
    /* border-radius: 50%; */
    background: #fff;
}

.header-text {
    flex: 1 1 0;
    text-align: center;
    margin: 0 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.board-title {
    font-size: 30px;
    font-weight: 900;
    color: #1A3C34;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
    text-transform: uppercase;
    font-family: 'Oswald', 'Arial Narrow', 'Helvetica Condensed', sans-serif;
}

.ministry-text {
    font-size: 20px;
    color: #222;
    margin-bottom: 0;
    font-family: Arial, Helvetica, sans-serif;
    font-weight: 400;
}

.serial-number {
    font-size: 15px;
    font-weight: 700;
    color: #676060cd;
    /* margin-left: 300px !important; */

}

.institution-name {
    text-align: center;
    margin: 8px 0 25px 0;
    color: #1A3C34;
    font-family: sans-serif;
}

.institution-name h2 {
    font-size: 20px;
    font-weight: bolder;
    color: #101816;
    text-transform: uppercase;
}

.horizontal-line {
    border-top: 2px solid #000;
    margin: 10px 0 0 0;
}

.d-flex {
    display: flex;
    align-items: center;
    gap: 0;
}

.studentImg img {
    width: 60px;
    height: auto;
    display: block;
    margin: 0;
    padding: 0;
}

.testimonial-title {
    margin-left: -100px;
    text-align: left;
}

.testimonial-pink {
    font-size: 55px;
    font-weight: 900;
    font-style: italic;
    color: #ef466d;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    letter-spacing: 2px;
    margin: 0;
}

.certificate-body {
    font-size: 25px;
    font-family: 'Pacifico', 'Monotype Corsiva', 'Brush Script MT', cursive;
    margin: 10px 0 0 0;
}

.certificate-line {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    min-height: 30px;
}
.certificate-line-comment {
    display: flex;
    align-items: center;
    min-height: 30px;
}

.script-font {
    font-family: 'Pacifico', 'Monotype Corsiva', 'Brush Script MT', cursive;
    font-size: 20px;
}

.underline-long {
    border-bottom: 1.5px solid #000;
    height: 32px;
    margin: 0 10px;
    width: 70%;
    font-family: 'Libre Baskerville', 'Times New Roman', serif !important;
}


.underline-medium {
    border-bottom: 1.5px solid #000;
    height: 22px;
    /* margin: 0 10px; */
    width: 55%;
    font-family: 'Libre Baskerville', 'Times New Roman', serif !important;
    font-size: 14px;
    font-weight: 800 !important;
}

.underline-short {
    border-bottom: 1.5px solid #000;
    height: 30px;
    width: 30%;
    /* margin: 0 10px; */
    font-family: 'Libre Baskerville', 'Times New Roman', serif !important;
    font-size: 20px !important;
}

.certificate-details {
    text-align: left;
    margin-top: 10px;
    font-size: 16px;
    color: #000;
    font-weight: 400;
    letter-spacing: 0.2px;
    margin-left: 10px;
}

.italic-details {
    font-family: 'Lobster', cursive;
    font-size: 22px !important;
    font-weight: 700 !important;
    color: #000;

}

.comment {
            font-family: 'Lobster', cursive;
            font-size: 19px !important;
            font-weight: 700 !important;
            color: #000;
    
}

.certificate-details p {
    margin-bottom: 2px;
}

.performance-section {
    margin-top: 10px;
}

.performance-content {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.performance-left {
    flex: 1;
}

.performance-line {
    display: flex;
    /* align-items: center; */
    margin-bottom: 10px;
}

.performance-line span {
    font-style: normal;
    font-size: 18px;
    color: #000;
    font-family: 'Lobster', cursive;
    font-weight: 700 !important;
}

.underline-performance {
    border-bottom: 1.5px solid #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif !important;
    font-weight: 600 !important;
    width: 80%;
}
.underline-null{
    border-bottom: 1.5px solid #000;
    padding-left: 2px;
    font-family: 'Libre Baskerville', 'Times New Roman', serif !important;
    font-weight: 600 !important;
    width: 400px;
    height: 30px;
}

.qr-code-section {
    flex-shrink: 0;
    margin-left: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qr-code {
    width: 100px;
    height: 100px;
    border: 1px solid #ccc;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f9f9f9;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    font-size: 10px;
    font-weight: 400;
}

.qr-code img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.footer-section {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-top: 50px;
    padding-top: 20px;
}

.signature-section {
    text-align: center;
    flex: 1;
}

.signature-line {
    border-bottom: 1.5px solid #000;
    width: 180px;
    margin: 0 auto 8px auto;
}

.signature-title {
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 3px;
    color: #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    letter-spacing: 0.5px;
}

.signature-subtitle {
    font-size: 12px;
    color: #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    font-style: italic;
    font-weight: 400;
}

.seal-container {
    flex-shrink: 0;
    margin: 0 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.seal {
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.seal-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

@media print {

    .header-text {
        /* flex: 1 1 0; */
        text-align: center !important;
        margin: 0 10px !important;
    }


    .circle-logo img {
        width: 100px !important;
        height: 100px !important;
        background: #fff;
    }


    .board-title {
        font-size: 20px !important;
        font-weight: 900 !important;
    }

    .ministry-text {
        font-weight: 900;
    }

    .serial-number {
        font-size: 15px;
        font-weight: 900;
        color: #676060cd;
        /* color: #2e2b2b; */
        /* margin-right: 5px; */
    }

    .institution-name h2 {
        font-weight: 900;
    }

    .qr-code {
        width: 90px;
        height: 90px;
        border: 1px solid #000;
        background-color: #fff;
    }

    .qr-code img {
        width: 100%;
        height: 100%;
    }

    .footer-section {
        display: flex !important;
        flex-direction: row !important;
        align-items: flex-end !important;
        justify-content: space-between !important;
        gap: 0 !important;
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .signature-section {
        flex: 1 1 0;
        text-align: center;
    }

    .seal-container {
        margin: 0 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .seal {
        margin: 0 auto;
    }

    @page {
        size: 8.5in 11in;
        margin: 0;
    }
}

@media (max-width: 767px) {
    .certificate-container {
        padding: 15px;
    }

    .header-section {
        flex-direction: row;
        gap: 10px;
    }

    .circle-logo img {
        width: 40px;
        height: 40px;
    }

    .board-title {
        font-size: 14px;
    }

    .ministry-text {
        font-size: 15px;
    }

    .institution-name h2 {
        font-size: 12px;
    }

    .testimonial-pink {
        font-size: 30px;
    }

    .certificate-body {
        font-size: 14px;
        line-height: 1.4;
    }

    .performance-content {
        flex-direction: column;
        gap: 15px;
    }

    .qr-code-section {
        margin-left: 0;
    }

    .qr-code {
        width: 80px;
        height: 80px;
    }

    .footer-section {
        flex-direction: column;
        gap: 15px;
    }

    .seal-container {
        margin: 0;
        order: -1;
    }

    .seal {
        width: 50px;
        height: 50px;
    }
}
</style>