<template>
  <div>
    <transition name="fade" mode="out-in">
      <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active" aria-current="page">
              Teacher LessonNote
            </li>
          </ol>
        </nav>

        <div class="main-card mb-3 card shadow">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="row mb-3">
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Term</span>
                      </div>
                      <select class="form-control custom-select" v-model="filter.sessTermId"
                        @change="getSchoolProgrammes(filter.sessTermId)">
                        <option value="">-- Select Term --</option>
                        <option v-for="term in sesTermAll" :key="term.id" :value="term.id">
                          {{ term.term_name }}
                        </option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Programme</span>
                      </div>
                      <select class="form-control custom-select" v-model="filter.progId"
                        @change="getClasses(filter.progId)">
                        <option value="">--Select Programme--</option>
                        <option v-for="prog in school_programmes" :key="prog.id" :value="prog.id">
                          {{ prog.name }}
                        </option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-2 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading == true">
                          <i class="fa fa-spinner fa-pulse fa-1x"></i>
                        </span>
                        <span class="input-group-text" v-else>Class</span>
                      </div>
                      <select class="form-control custom-select" v-model="filter.classDescId"
                        @change="getSubject(filter.classDescId)">
                        <option value="">-- Select Class --</option>
                        <option v-for="class_desc in class_descriptions" :key="class_desc.id" :value="class_desc.id">
                          {{ class_desc.name }}
                        </option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getSubjectLoading == true">
                          <i class="fa fa-spinner fa-pulse fa-1x"></i>
                        </span>
                        <span class="input-group-text" v-else>Subject</span>
                      </div>
                      <select class="form-control custom-select" v-model="filter.subjectId">
                        <option value="">-- Select Subject --</option>
                        <option v-for="subj in subjects" :key="subj.subject_id" :value="subj.sub_id">
                          {{ subj.subject_name}}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-1 mb-2 d-flex align-items-center">
                    <button class="btn btn-sm btn-alternate btn-block" @click="fetchScheme">
                      FETCH
                    </button>
                  </div>
                </div>
                <br />
                <div class="alert alert-warning text-center" v-if="!filter.sessTermId ||
                  !filter.progId ||
                  !filter.subjectId ||
                  !filter.classDescId
                  ">
                  <i class="fas fa-info-circle"></i>
                  <b>Select all filters to fetch scheme of work</b>
                </div>
                <div class="card">
                  <VueElementLoading :active="schemeLoading" spinner="line-scale" color="var(--primary)" />
                  <div class="card-header p-1 px-2" style="background-color: #038700"></div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-4" style="cursor: pointer;"  v-for="(week, i) in groupedScheme" :key="i">
                        <inertia-link 
                          :href="`/digital_class/teacher_lesson_note/topic?weekId=${week.id}&sessTermId=${filter.sessTermId}&classDescId=${filter.classDescId}&progId=${filter.progId}&subjectId=${filter.subjectId}`"
                        style="text-decoration: none">
                          <div class="card mt-4 mt-lg-5 mt-md-5 shadow-lg" style="border-radius: 13px !important">
                            <div class="card-body card-hover">
                              <div>
                                <div class="row">
                                  <div class="col-md-6  mb-3">
                                    <div class="px-x py-1 btn-g text-center mt-md-3 w-75">
                                      {{ week.week_name }}
                                    </div>
                                  </div>
                                  <div class="col-md-6 mb-3">
                                    <div>
                                      <strong
                                        style="font-size: 13px !important;color: #000000 !important;font-weight: 600 !important;">Topic
                                        :</strong>
                                      <span style="color: #000000; font-weight: 600">{{ week.topic_count }}</span>
                                    </div>
                                    <div class="mt-2">
                                      <strong
                                        style="font-size: 13px !important;color: #000000 !important;font-weight: 600 !important;">Sub-Topic
                                        :</strong>
                                      <span class="badge badge-pill badge-success px-3"
                                        style="border-radius: 11px !important;background-color: #8EB424 !important;">{{ week.sub_topic_count }}</span>
                                    </div>
                                  </div>
                                  <div class="col-md-9 mb-4 mt-4 mt-sm-3 mt-lg-4 mt-md-4">
                                    <div class="d-flex">
                                      <div>
                                        <img style="font-weight: 700 !important;font-size: 20px !important;"
                                          src="/images/Assessment.png" alt="" class="img-fluid" />
                                      </div>
                                      <div>
                                        <h5 style="
                                              font-weight: 700;
                                              font-size: 600;
                                              color: #000000;
                                            ">
                                          Week Assessment : {{ week.quiz_count }}
                                        </h5>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </inertia-link>
                      </div>
                      

                    </div>
                   
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer">
            <!-- <pagination
              :links="all_student_request.students.links"
              v-on:fetchDataFrom="getNextPage($event)"
            ></pagination> -->
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>
<style scoped>
.btn-g {
  color: #F5F5F5;
  background: #0a6914 !important;
  font-weight: 500;
  font-size: 14px !important;
  border-radius: 35px !important;
}
</style>
  
<script>
import vueEasyPrint from "vue-easy-print";
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";

import vSelect from "vue-select";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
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
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    vueEasyPrint,
  },
  data() {
    return {
      session_term: {},
      student_analytics: [],
      heading: "Lesson Note",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      schemeLoading: false,
      school_programmes: {},
      getClassesLoading: false,
      getSubjectLoading: false,
      term: [],
      classes: {},
      subjects: {},
      currentScheme: {},
      prog_classes: [],
      class_descriptions: {},
      current: [],
      subschid: this.$cookies.get("current_sub_school"),
      filter: {
        classDescId: "",
        subjectId: "",
        progId: "",
        sessTermId: "",
      },
      sesTermAll: "",
      groupedScheme: {},

    };
  },
  methods: {

    //func to get scheme
    getScheme(filters = null, url = false) {
      this.schemeLoading = true;
      this.getData(this.filters);
      axios
        .post("/digital_class/teacher_lesson_note/get_scheme_of_work", { filters: filters })
        .then((res) => {
          this.groupedScheme = res.data;
          this.schemeLoading = false;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },

    fetchScheme() {
      // eventBus.$emit('update-filter', this.filter.progId );
      // console.log('Emitted update-filter event with filter:',  this.filter.progId);
      this.getScheme(this.filter);
      
    },
    // Get all Term
    getAllTerm() {
      this.loading = true;
      axios
        .get("/digital_class/teacher_lesson_note/get_all_term")
        .then((res) => {
          this.sesTermAll = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },


    reloadData() {
      this.getAllTerm();
      this.getSchoolProgrammes(this.filter.sessTermId);
    },

    getSchoolProgrammes() {
      axios.get("/digital_class/teacher_lesson_note/get_all_programmes/" + this.filter.sessTermId).then((res) => {
        this.school_programmes = res.data.data;
      });
    },

    getClasses() {
      this.filter.classDescId = "";
      this.getClassesLoading = true;

      axios
        .get("/digital_class/teacher_lesson_note/get_class_only/" + this.filter.progId)
        .then((res) => {
          this.class_descriptions = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    getSubject() {
      // this.filter.subjectId = "";
      this.getSubjectLoading = true;
      axios
        .get("/digital_class/teacher_lesson_note/get_programme_subject/" + this.filter.progId)
        .then((res) => {
          this.subjects = res.data.data;
        })
        .catch((err) => {
          //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getSubjectLoading = false;
        });
    },

    getData() {
      this.selectedTerm = this.sesTermAll.filter(
        (e) => e.id == this.filter.sessTermId
      );
      this.selectedSubj = this.subjects.filter(
        (e) => e.id == this.filter.subjectId
      );
      this.selectedClass = this.class_descriptions.filter(
        (e) => e.id == this.filter.classDescId
      );
      this.selectedProg = this.school_programmes.filter(
        (e) => e.id == this.filter.progId
      );
    },
  },
  computed: {},
  mounted() {
    this.filter.sessTermId = this.$page.props.active_session.term_id;
    this.reloadData();
  },

  watch: {
    "filter.progId": function () {
      this.getClasses();
    },
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped lang="scss">

  .card-hover {

    &:hover {
      background-color: #e6ffe6;
      // background-color: #e6f7ff;
    }
  }
</style>
  
 
  