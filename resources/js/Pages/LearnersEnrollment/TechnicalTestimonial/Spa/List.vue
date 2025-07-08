<template>
    <div class="card">
        <div class="watermark" id="watermark">DIPER</div>

        <div class="container-fluid">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div v-if="error" class="col-md-12 alert alert-danger text-center">
                {{ error }}
            </div>
            <div v-else-if="!technicalStudents.length && !loading" class="col-md-12 alert alert-info text-center">
                <h5>No Technical candidates found for the selected session term.</h5>
            </div>
            <div v-else-if="technicalStudents.length" class="row">
                <div class="col-md-12">
                    <div class="header-content">
                        <div class="text-center">
                            <img src="/assets/web_assets/img/OgunLogo1.jpg" alt="Ogun State Logo"
                                style="height: 100px; width: 100px" class="state-logo" />
                        </div>
                        <h3 class="text-center ministry-text">
                            MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY
                        </h3>
                        <p class="text-center department-text">
                            DEPARTMENT OF SECONDARY AND HIGHER EDUCATION
                        </p>
                        <br />
                        <p class="text-left school-name">
                            SCHOOL NAME: <strong>{{ school_name }}</strong>
                        </p>
                        <p class="text-left school-code">
                            SCHOOL CODE: <strong>{{ school_code }}</strong>
                        </p>
                        <p class="text-left principal-name">
                            NAME OF PRINCIPAL: <strong>{{ school_head }}</strong>
                        </p>
                        <br />
                    </div>
                </div>

                <div class="col-md-12">
                    <h4 class="text-center table-title">
                        {{ session }} CANDIDATES
                    </h4>

                    <table class="table table-striped table-bordered table-responsive-sm">
                        <thead class="thead">
                            <tr>
                                <th width="5%">S/N</th>
                                <th width="8%">Passport</th>
                                <th width="10%">LIN</th>
                                <th width="10%">Last Name</th>
                                <th width="10%">First Name</th>
                                <th width="10%">Other Name</th>
                                <th width="8%">Sex</th>
                                <th width="10%">Class</th>
                                <th width="15%">Academic Ability</th>
                                <th width="14%">Conduct</th>
                            </tr>
                        </thead>
                        <tbody class="tbody">
                            <tr v-for="(student, idx) in technicalStudents" :key="student.id">
                                <td>{{ idx + 1 }}</td>
                                <td>
                                    <img :src="student.registration?.user?.image || defaultImage" alt="Student Passport"
                                        width="40" height="40" class="student-passport"
                                        @error="handleImageError($event)" />
                                </td>
                                <td>{{ student.registration?.user?.userid ?? 'N/A' }}</td>
                                <td>{{ student.registration?.user?.lname ?? 'N/A' }}</td>
                                <td>{{ student.registration?.user?.fname ?? 'N/A' }}</td>
                                <td>{{ student.registration?.user?.mname ?? 'N/A' }}</td>
                                <td class="text-capitalize">{{ student.registration?.user?.sex }}</td>
                                <td>
                                    {{
                                    student.registration?.class_school?.class_description[0]?.class_programme[0]?.classess[0]?.name
                                    ?? 'N/A' }} {{
                                    student.registration?.class_school?.class_description[0]?.name || ''
                                    }}
                                </td>
                                <td class="wrap-text">{{ student?.academic_ability ?? 'N/A' }}</td>
                                <td class="wrap-text">{{ student.conduct ?? 'N/A' }}</td>

                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import axios from "axios";

export default {
    components: {
        VueElementLoading,
    },
    props: {
        school_id: {
            type: [Number, String],
            required: true,
        },
        sessTermId: {
            type: [Number, String],
            required: true,
        },
    },
    data() {
        return {
            defaultImage:
                "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSyudBxqf1sdD2e3L4nI3nqsMt1_tceOyuZ7A&usqp=CAU",
            technicalStudents: [],
            loading: false,
            error: null,
            session: null,
            term: null
        };
    },
    computed: {
        school_name() {
            return this.$page.props.auth.school?.school_name ?? "N/A";
        },
        school_code() {
            return this.$page.props.auth.school?.school_code ?? "N/A";
        },
        school_head() {
            return this.$page.props.auth.school?.school_head ?? "N/A";
        },
        session_name() {
            return (
                (this.$page.props.active_session?.session_name ?? "") +
                " " +
                (this.$page.props.active_session?.term_name ?? "")
            ).trim() || "N/A";
        },
    },
    mounted() {
        this.getNecoStudents();
    },
    methods: {
        async getNecoStudents() {
            this.loading = true;
            this.error = null;
            const payload = {
                school_id: this.school_id,
                sesterm_id: this.sessTermId,
            };

            try {
                const response = await axios.get(
                    this.route("learners_enrollment.technical.spa.technical_students"),
                    { params: payload }
                );

                this.technicalStudents = response.data.data;
                this.session = response.data.session_name;
                this.term = response.data.term_name;
            } catch (err) {
                this.error = "Failed to fetch NECO students. Please try again later.";
            } finally {
                this.loading = false;
            }
        },
        handleImageError(event) {
            event.target.src = this.defaultImage;
        },
    },
};
</script>

<style>
table,
td,
th,
tr {
    border: 1px solid grey !important;
    border-collapse: collapse !important;
}

#watermark {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 200px;
    font-weight: bold;
    color: rgba(0, 0, 0, 0.1);
    transform: rotate(-30deg);
    pointer-events: none;
    z-index: 0;
    user-select: none;
}

@media print {
    #watermark {
        display: none;
    }
}

@media (max-width: 768px) {
    .ministry-text {
        font-size: 1.2rem;
    }

    .department-text {
        font-size: 1rem;
    }

    .school-name,
    .school-code,
    .principal-name {
        font-size: 0.9rem;
    }

    .table-title {
        font-size: 1.1rem;
    }

    .table {
        font-size: 0.8rem;
    }

    .table th,
    .table td {
        padding: 6px;
        font-size: 0.8rem;
    }

    .table img {
        width: 30px;
        height: 30px;
    }

    .table-responsive-sm {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
}

/* Media query for mobile phones (max-width: 576px) */
@media (max-width: 576px) {
    .ministry-text {
        font-size: 0.85rem;
    }

    .department-text {
        font-size: 0.75rem;
    }

    .school-name,
    .school-code,
    .principal-name {
        font-size: 0.75rem;
    }

    .table-title {
        font-size: 0.85rem;
    }

    .table {
        font-size: 0.75rem;
    }

    .table th,
    .table td {
        padding: 5px;
        font-size: 0.65rem;
    }

    .table img {
        width: 25px;
        height: 25px;
    }

    .state-logo {
        height: 80px !important;
        width: 80px !important;
    }

    .header-content {
        text-align: center;
    }
}
</style>
