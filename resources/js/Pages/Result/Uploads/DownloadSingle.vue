<template>
    <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <!-- <form> -->
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-12 text-center">
                <h4>Step 1</h4>
            </div>
            <div class="col-md-12 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Category</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.category" @change="getType(filter.category)" required>
                        <option value="">--Select category--</option>
                        <option value="ca">CA</option>
                        <option value="exam">Exam</option>
                    </select>
                </div>
            </div>
            <div class="col-md-12 mt-4" v-if="filter.category == 'ca'">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Type</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.type" @change="getEntities(filter.type)" required>
                        <option value="">--Select Type--</option>
                        <option v-for="(type, index) in caType" :key="type.display_name"
                            :value="index">
                            {{type.display_name}}
                        </option>
                    </select>
                </div>
            </div>
        </div><hr>
        <div class="row text-center mt-3 pt-2 pb-2" v-if="regStudents.length">
            <div class="col-sm-12 pt-2">
                <h4 class="mb-2">Step 2</h4>
                <button class="btn btn-success mt-2" :disabled="filter.category == ''"  @click="downloadExcel">
                    <i class="fa fa-download mr-2"></i>Download Sample
                </button>
            </div>
        </div>
    </div>
    <!-- </form> -->
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
    props: {
        my_modal: Object,
        currentAllocation: {}
    },
    components: {
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    metaInfo() {
        return {
        title: "EDUTAMS - Download Results Template"
        };
    },
    data() {
        return {
            loading: false,
            errors: {},
            filter: {
                category: '',
                type: ''
            },
            settings: {},
            caType: {},
            caBreakDown: {},
            maxScore: '',
            displayName: '',
            regStudents: {},
            resultUploadChoice: {}
        }
    },
    methods: {
        downloadExcel(){
            axios({
                    url: route('result.admin.uploads.single'),
                    method: 'post',
                    data: {
                        progId: this.currentAllocation.prog_id,
                        classId: this.currentAllocation.class_description_id,
                        classname: this.currentAllocation.className,
                        progName: this.currentAllocation.prog_name,
                        subjectId: this.currentAllocation.subject_id,
                        subjectName: this.currentAllocation.subject_name,
                        category: this.filter.category,
                        type: this.filter.type,
                        students: this.regStudents,
                        caBreakDown: this.caBreakDown,
                        displayName: this.displayName,
                        school_id: this.$page.props.auth.school.id,
                        sessTerm: this.currentAllocation.session_term_id
                    },
                    responseType: 'blob',
                }).then((response) => {
                     var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                     var fileLink = document.createElement('a');

                     fileLink.href = fileURL;
                     fileLink.setAttribute('download', this.currentAllocation.sesname + ' - ' + this.currentAllocation.term_name + '_' + this.currentAllocation.className + '_'
                     + this.currentAllocation.subject_name + '_' + this.displayName + '_' + this.$page.props.auth.school.school_name +'_result.xlsx');
                     document.body.appendChild(fileLink);

                     fileLink.click();
                });
        },
        getResultUploadChoice() {
            this.loading = true;
            axios
                .post(this.$route('result.admin.upload.marks_configuration'), {
                    progId: this.currentAllocation.prog_id,
                    sessTerm: this.currentAllocation.session_term_id
                })
                .then((res) => {
                    this.resultUploadChoice = res.data;
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        async getType(category){
            this.loading = true;
            await axios
                .post(route('result.admin.uploads.marks_configuration'), {
                    progId: this.currentAllocation.prog_id,
                    sessTerm: this.currentAllocation.session_term_id
                })
                .then((res) => {
                    this.settings = res.data;
                    if (category == 'exam'){
                        this.caBreakDown =
                            {"entity":{
                                display_name: "Exam",
                                max_score: this.settings[0].exam_max_score
                            }}
                        this.displayName = "Exam";
                        this.getStudents('exam');
                    }
                    this.caType = JSON.parse(this.settings[0].ca_content);
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        getEntities(type){
            this.caBreakDown = this.caType[type].entities;
            this.displayName = this.caType[type].display_name;
            this.getStudents(type);
        },
        async getStudents(param){
            this.loading = true;
            await axios.post(route('result.admin.uploads.registered_students'), {
                data: param,
                progId: this.currentAllocation.prog_id,
                classId: this.currentAllocation.class_description_id,
                subjectId: this.currentAllocation.subject_id,
                schoolId: this.$page.props.auth.school.id,
                sessTerm: this.currentAllocation.session_term_id
            })
            .then((res) => {
                this.regStudents = res.data
            })
            .catch((err) => {
            //    swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
                this.loading = false;
            })
        },
        closeMe() {
            this.my_modal.hide("download-result");
        },
    },
    mounted() {
    }
}
</script>
<style scoped>

</style>
