<template>
    <div class="certificate-container">
        <div class="outer-border">
            <div class="inner-border">
                <!-- Header Section -->
                <div class="header-section">
                    <div class="logo-container">
                        <img :src="OGST" alt="OGST Logo">
                    </div>
                    <div class="header-text">
                        <h1>OGUN STATE TECHNICAL AND VOCATIONAL</h1>
                        <h1>EDUCATION BOARD (OGSTVEB)</h1>
                        <p><b>Ministry of Education, Science and Technology,</b></p>
                        <p><b>Abeokuta, Ogun State.</b></p>
                    </div>
                    <div class="logo-container">
                        <img :src="vocationalLogo" alt="Vocational Logo">
                    </div>
                </div>

                <!-- Institution Name -->
                <div class="institution-name">
                    <h2><b>GOVERNMENT TECHNICAL AND VOCATIONAL COLLEGE</b></h2>
                </div>

                <!-- Horizontal Line -->
                <div class="horizontal-line"></div>

                <!-- Testimonial Title -->
                <div class="testimonial-title">
                    <h1>Testimonial</h1>
                </div>

                <!-- Certificate Body -->
                <div class="certificate-body">
                    <div class="certificate-line">
                        <span>This is to certify that</span>
                        <div class="name-underline"></div>
                    </div>
                    <div class="certificate-line">
                        <span>has completed a three years course of Instruction this Day</span>
                        <div class="date-underline"></div>
                    </div>
                    <div class="certificate-line">
                        <span>in</span>
                        <div class="course-underline"></div>
                        <span>at this Institution</span>
                    </div>
                    <div class="certificate-details">
                        <p>The syllabus followed, covered the National Technical Certificate (NTC),</p>
                        <p>National Business Certificate (NBC),</p>
                        <p>End of Course Certificate and</p>
                        <p>Federal Ministry of Labour Trade Tests Grades III and II</p>
                    </div>
                </div>

                <!-- Academic Performance and QR Code Section -->
                <div class="performance-section">
                    <div class="performance-content">
                        <div class="performance-left">
                            <div class="performance-line">
                                <span>Academic Ability:</span>
                                <div class="underline-performance"></div>
                            </div>
                            <div class="performance-line">
                                <span>Conduct:</span>
                                <div class="underline-performance"></div>
                            </div>
                        </div>
                        <div class="qr-code-section">
                            <div class="qr-code">
                                <img :src="qrCode" alt="QR Code" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Section -->
                <div class="footer-section">
                    <div class="signature-section">
                        <div class="signature-line"></div>
                        <p class="signature-title">EXECUTIVE SECRETARY</p>
                        <p class="signature-subtitle">Ogun State Technical And Vocational Education Board</p>
                    </div>
                    <div class="seal-container">
                        <div class="seal">
                            <img :src="starburst" alt="Official Seal" class="seal-image">
                        </div>
                    </div>
                    <div class="signature-section">
                        <div class="signature-line"></div>
                        <p class="signature-title">PRINCIPAL</p>
                        <p class="signature-subtitle">Government Science and Technical College</p>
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
            starburst: "/images/starburst_shape_logo-removebg-preview.png",
            qrCode: "/images/actual-qr-code.png", // Replace with the actual QR code image path
        };
    },
    methods: {
        // Add methods here if needed
    }
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    background-color: #f3f4f6;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.certificate-container {
    background-color: white;
    width: 100%;
    max-width: 850px;
    aspect-ratio: 8.5/11;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
}

.outer-border {
    border: 3px solid #000;
    height: 100%;
    padding: 15px;
}

.inner-border {
    border: 1px solid #000;
    height: 100%;
    padding: 15px;
    display: flex;
    flex-direction: column;
}

.header-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
    gap: 15px;
}

.logo-container {
    flex-shrink: 0;
}

.logo-container img {
    width: 50px;
    height: 50px;
    object-fit: contain;
}

.header-text {
    text-align: center;
    flex: 1;
    line-height: 1.1;
}

.header-text h1 {
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 2px;
    color: #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    letter-spacing: 0.5px;
}

.header-text p {
    font-size: 10px;
    margin-bottom: 1px;
    color: #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    font-style: italic;
}

.institution-name {
    text-align: center;
    margin-bottom: 10px;
}

.institution-name h2 {
    font-size: 14px;
    font-weight: bolder;
    color: #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    letter-spacing: 1px;
}

.horizontal-line {
    border-top: 2px solid #000;
    margin-bottom: 15px;
}

.testimonial-title {
    text-align: center;
    margin-bottom: 20px;
}

.testimonial-title h1 {
    font-size: 40px;
    font-weight: bolder;
    font-style: italic;
    color: #ef466d;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    letter-spacing: 2px;
}

.certificate-body {
    flex: 1;
    font-size: 18px;
    font-weight: bold;
    line-height: 1.5;
    font-family: 'Monotype Corsiva', 'Lucida Calligraphy', 'Brush Script MT', 'Times New Roman', cursive;
    margin-bottom: 15px;
}

.certificate-line {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    min-height: 25px;
}

.certificate-line span {
    font-style: normal;
    color: #000;
    font-weight: 400;
    letter-spacing: 0.3px;
}

.name-underline {
    border-bottom: 1.5px solid #000;
    height: 20px;
    margin: 0 10px;
    width: 350px;
}

.date-underline {
    border-bottom: 1.5px solid #000;
    height: 20px;
    width: 100px;
    margin: 0 10px;
}

.course-underline {
    border-bottom: 1.5px solid #000;
    height: 20px;
    margin: 0 10px;
    width: 300px;
}

.certificate-details {
    text-align: center;
    margin-top: 20px;
    font-style: normal;
    line-height: 1.4;
    font-size: 12px;
    color: #000;
    font-weight: 400;
    letter-spacing: 0.2px;
}

.certificate-details p {
    margin-bottom: 3px;
}

.performance-section {
    margin-top: 30px;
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
    align-items: center;
    margin-bottom: 15px;
}

.performance-line span {
    font-style: normal;
    font-size: 12px;
    color: #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    font-weight: 400;
    letter-spacing: 0.3px;
}

.underline-performance {
    border-bottom: 1.5px solid #000;
    height: 20px;
    width: 180px;
    margin-left: 10px;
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
    margin-top: 30px;
    padding-top: 20px;
}

.signature-section {
    text-align: center;
    flex: 1;
}

.signature-line {
    border-bottom: 1.5px solid #000;
    width: 140px;
    height: 1px;
    margin: 0 auto 8px auto;
}

.signature-title {
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 3px;
    color: #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    letter-spacing: 0.5px;
}

.signature-subtitle {
    font-size: 8px;
    color: #000;
    font-family: 'Libre Baskerville', 'Times New Roman', serif;
    font-style: italic;
    font-weight: 400;
}

.seal-container {
    flex-shrink: 0;
    margin: 0 30px;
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
    body { background: white; padding: 0; }
    .certificate-container {
        box-shadow: none;
        max-width: none;
        width: 8.5in;
        height: 11in;
        padding: 15px;
    }
    .outer-border { border-width: 2px; padding: 10px; }
    .inner-border { border-width: 1px; padding: 10px; }
    .qr-code { width: 90px; height: 90px; border: 1px solid #000; background-color: #fff; }
    .qr-code img { width: 100%; height: 100%; }
}

@media (max-width: 767px) {
    .certificate-container { padding: 15px; }
    .header-section { flex-direction: column; gap: 10px; }
    .logo-container img { width: 40px; height: 40px; }
    .header-text h1 { font-size: 12px; }
    .header-text p { font-size: 9px; }
    .institution-name h2 { font-size: 12px; }
    .testimonial-title h1 { font-size: 30px; }
    .certificate-body { font-size: 16px; line-height: 1.4; }
    .performance-content { flex-direction: column; gap: 15px; }
    .qr-code-section { margin-left: 0; }
    .qr-code { width: 80px; height: 80px; }
    .footer-section { flex-direction: column; gap: 15px; }
    .seal-container { margin: 0; order: -1; }
    .seal { width: 50px; height: 50px; }
}
</style>