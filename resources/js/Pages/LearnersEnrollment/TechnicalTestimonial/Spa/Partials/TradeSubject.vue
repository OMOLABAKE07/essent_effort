<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <div class="col-md-12">
                <!-- <VueElementLoading :active="TechnicalStudentLoading" spinner="line-scale" color="var(--primary)" /> -->
                <div>
                    <div class="table-responsive-sm">
                        <table class="table table-bordered table-sm table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="40%">Basic Info</th>
                                    <th width="10%">Maths</th>
                                    <th width="10%">Carpentary</th>
                                    <th width="10%">Weldering</th>
                                    <th width="10%">Furniture</th>
                                    <th width="10%">Bakery</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(student, index) in technicalStudents" :key="student.id">
                                    <td>{{ index + 1 }}</td>
                                    <td>
                                        <div class="widget-content p-0">
                                            <div class="widget-content-wrapper">
                                                <div class="widget-content-left mr-3">
                                                    <img widtd="42" :src="student?.registration?.user?.image"
                                                        height="50" alt="" class="rounded" />
                                                </div>
                                                <div class="widget-content-left">
                                                    <div class="widget-heading">
                                                        {{ student.registration?.user?.lname }}
                                                        {{ student.registration?.user?.mname }}
                                                        {{ student.registration?.user?.fname }}
                                                    </div>
                                                    <div class="widget-subheading">
                                                        {{ student.registration?.user?.sex || 'N/A'
                                                        }},
                                                        {{ student.registration?.user?.dob || 'N/A'
                                                        }}
                                                    </div>
                                                </div>
                                                <div class="widget-content-right">
                                                    <div class="badge badge-danger">
                                                        {{ student.registration?.user?.userid }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>x</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>x</td>
                                    <td>x</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";

export default {
    components: {
        VueMask,
        ImageUpload,
        VueElementLoading,
        "v-select": vSelect,
    },
    props: ["data", "my_modal"],
    data() {
        return {
            form: {
                academic_ability: '',
                conduct: '',
            },
            TechnicalStudentLoading:false,
            loading: false,
            technicalStudents: [],
            count:''
        };
    },
    methods: {
        

        closeMe() {
            this.my_modal.hide("trade-subject");
        },

        getTechnicalStudents(id = null) {
            this.TechnicalStudentLoading = true;
            this.error = null;
            const payload = {
                sesterm_id: this.$page.props.active_session.id,
                school_id:this.$page.props.auth.school.id,
            }

            axios
                .get(
                    route('learners_enrollment.technical.spa.technical_students', payload)
                )
                .then((res) => {
                    this.technicalStudents = res.data.data;
                    this.count = res.data.count;
                })
                .catch((err) => {
                    this.error = 'Failed to fetch technicalstudents. Please try again later.';
                    this.TechnicalStudentLoading = false;
                })
                .finally(() => {
                    this.TechnicalStudentLoading = false;
                });
        },

        getTechnicalStudents(id = null) {
            this.TechnicalStudentLoading = true;
            this.error = null;
            const payload = {
                sesterm_id: this.$page.props.active_session.id,
                school_id: this.$page.props.auth.school.id,
            }

            axios
                .get(
                    route('learners_enrollment.technical.spa.technical_students', payload)
                )
                .then((res) => {
                    this.technicalStudents = res.data.data;
                    this.count = res.data.count;
                })
                .catch((err) => {
                    this.error = 'Failed to fetch technicalstudents. Please try again later.';
                    this.TechnicalStudentLoading = false;
                })
                .finally(() => {
                    this.TechnicalStudentLoading = false;
                });
        },


    },
    mounted() {
       this. getTechnicalStudents()
    },
};
</script>

<style scoped>
.form-label {
    font-weight: bold;
}

.form-control {
    width: 100%;
}

.form-text {
    font-size: 0.8rem;
}
</style>