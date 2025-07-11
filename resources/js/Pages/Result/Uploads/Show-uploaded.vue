<template>
  <div>
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey"/> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i
            class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"
          ></i>
          Upload Results
        </div>
        <div
          class="btn-actions-pane-right actions-icon-btn"
          v-if="
            filter.sessTermId &&
            filter.classDescId &&
            filter.progId &&
            allocations.length != ''
          "
        >
          <button
            class="btn btn-info"
            @click="$bvModal.show('download-combined-subject')"
          >
            Download ({{ classDescName }}) Scoresheet
          </button>
          <button
            class="btn btn-success ml-2"
            @click="$bvModal.show('upload-combined-subject')"
          >
            Upload ({{ classDescName }}) Scoresheet
          </button>
          <button
            class="btn btn-warning text-white ml-2"
            @click="submitAllSubjectScores"
          >
            Submit All Scores
          </button>
        </div>
      </div>

      <div class="card-body">
        <div
          v-if="duplicates.length"
          class="alert alert-danger alert-dismissible fade show"
        >
          <button type="button" class="close" data-dismiss="alert">
            &times;
          </button>
          <strong>Note:</strong> You have to upload CA score(s) for the
          underlisted ({{ duplicates.length }}) Student(s) before you can upload
          Exam scores
          <ul class="mt-2">
            <li v-for="student_details in duplicates" :key="student_details.id">
              {{ student_details.duplicate }}
            </li>
          </ul>
        </div>
        <div class="row mb-3">
          <div class="col-12" v-if="allocations.length">
            <div class="alert alert-info">
              Note! Should you not have Microsoft Excel version higher than 2013
              install on your PC, you can also use the Open source WPS for
              result sheet download and Editing click the button below to
              download the latest WPS
              <a href="https://www.wps.com"
                ><button class="btn btn-primary ml-2">Download</button></a
              >
            </div>
          </div>
          <div class="col-12" v-if="info">
            <div class="alert alert-info text-center">
              <!-- {{info}} -->
              <h5>
                Note: You are Uploading for
                {{ info.session_name + " - " + info.term_name }}
              </h5>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session-Term</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.sessTermId"
                @change="
                  searchSubjectAllocation();
                  showDetails(filter.sessTermId);
                "
              >
                <option value="">-- Select Term --</option>
                <option
                  v-for="ses_term in sesTermAll"
                  :key="ses_term.id"
                  :value="ses_term.id"
                >
                  {{ ses_term.session_name + " - " + ses_term.term_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Programme</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.progId"
                @change="
                  getClasses(filter.progId);
                  searchSubjectAllocation();
                "
              >
                <option value="">-- Select Programme --</option>
                <option
                  v-for="prog in programmes"
                  :key="prog.id"
                  :value="prog.id"
                >
                  {{ prog.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getClassesLoading == true">
                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                </span>
                <span class="input-group-text" v-else>Class</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.classDescId"
                @change="
                  getSubject(filter.classDescId);
                  searchSubjectAllocation();
                  setClassName(filter.classDescId);
                "
              >
                <option value="">-- Select Class --</option>
                <option
                  v-for="class_desc in class_descriptions"
                  :key="class_desc.class_description_id"
                  :value="class_desc.class_description_id"
                >
                  {{ class_desc.className }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getSubjectLoading == true">
                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                </span>
                <span class="input-group-text" v-else>Subject</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.subjectId"
                @change="searchSubjectAllocation"
              >
                <option value="">-- Select Subject --</option>
                <option
                  v-for="subj in subjects"
                  :key="subj.subject_id"
                  :value="subj.subject_id"
                >
                  {{ subj.subject_name }}
                </option>
              </select>
            </div>
          </div>
        </div>
        <div
          class="scroll-area-lg"
          v-if="filter.progId != '' && allocations.length != ''"
        >
          <!-- <div v-if="duplicates.length" class="alert alert-danger alert-dismissible fade show">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  <strong>Note:</strong> The following student(s) you tried adding to your class has already been added to a class.
                  Please, check the registration history to see the class being added to and contact the class teacher for further actions.
                  <ul class="mt-2">
                    <li v-for="duplicate in duplicates" :key="duplicate.id">
                      {{ '(' + duplicate.user_id + ')' + ' - ' + duplicate.fullname}}
                    </li>
                  </ul>
                </div> -->
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="3%">#</th>
                <th>Session-Term</th>
                <th>Programme</th>
                <th>Class</th>
                <th>Subject</th>
                <th width="10%">Total Registered</th>
                <!-- <th width="10%" v-for="ca in caType" :key="ca.display_name"> {{'Total ' + '(' + ca.display_name + ')'}}</th> -->
                <th width="10%">Total (C.A)</th>
                <th>Total (Exam)</th>
                <th>Submission</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(allocation, index) in allocations" :key="index">
                <td>
                  {{ index + 1 }}
                </td>
                <td>
                  {{ allocation.sesname + " - " + allocation.term_name }}
                </td>
                <td>
                  {{ allocation.prog_name }}
                </td>
                <td>
                  {{ allocation.className }}
                </td>
                <td>
                  {{ allocation.subject_name }}
                </td>
                <td>
                  {{ allocation.total_reg }}
                </td>
                <!-- <td v-for="(ca, index) in caType" :key="ca.display_name">
                        {{allocation.result | ca1Count(index)}}
                      </td> -->
                <td>
                  {{ allocation.result | ca1Count(index) }}
                </td>
                <td>
                  {{ allocation.exam_upload_count }}
                </td>
                <td>
                  <span v-if="allocation.teacher_submit == 'yes'" class="ml-2"
                    >✔️</span
                  >
                </td>
                <td>
                  <div
                    class="btn-actions-pane-right text-capitalize actions-icon-btn"
                  >
                    <b-dropdown
                      toggle-class="btn-icon btn-icon-only"
                      variant="link"
                      right
                    >
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div
                        v-if="
                          allocation.exam_upload_count < allocation.total_reg &&
                          allocation.enable_result_upload == 'yes'
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            $bvModal.show('download-result');
                            setCurrentAllocation(allocation);
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Download Score Sheet</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            setCurrentAllocation(allocation); downloadCAExamExcel()
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>CA/Exam Scoresheet</span>
                        </button>
                      </div>
                      <div
                        v-if="
                          allocation.exam_upload_count < allocation.total_reg &&
                          allocation.enable_result_upload == 'yes'
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            $bvModal.show('upload-result');
                            setCurrentAllocation(allocation);
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Upload Scores</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            setAllocation(allocation);
                            $bvModal.show('ca_exam');
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Input Scores</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            $bvModal.show('upload-ca-exam');
                            setCurrentAllocation(allocation);
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Upload CA & Exam Scores</span>
                        </button>
                      </div>
                      <div
                        v-if="!allocation.result.length"
                        class="pl-4 text-danger font-weight-bold"
                      >
                        Scores not uploaded yet
                      </div>
                      <div
                        v-if="allocation.enable_result_upload != 'yes'"
                        class="pl-4 text-danger font-weight-bold"
                      >
                        Upload not enable yet
                      </div>
                      <div v-if="allocation.result.length">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <a
                            style="width: 100% !important"
                            :href="
                              '/result/admin/uploads/scoresheet/view/' +
                              allocation.id
                            "
                            class="profile"
                            target="_blank"
                            >View Score Sheet</a
                          >
                        </button>
                      </div>
                      <div
                        v-if="
                          allocation.result.length &&
                          allocation.teacher_submit != 'yes'
                        "
                      >
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            getCurrentAllocation(allocation);
                            $bvModal.show('confirm-delete');
                          "
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                          ></i>
                          <span>Purge Scores</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div
          class="alert alert-info text-center"
          v-if="filter.progId != '' && allocations.length == 0"
        >
          <h5>Teacher not allocated to selected class</h5>
        </div>
        <div class="alert alert-info text-center" v-if="filter.progId == ''">
          <h5>Select a Programme to view Allocations</h5>
        </div>
      </div>
    </div>
    <!-- </div> -->

    <!-- Download Result Template Modal  -->
    <b-modal
      id="download-result"
      hide-footer
      :title="
        'Download Sample for ' +
        currentAllocation.subject_name +
        ' (' +
        currentAllocation.className +
        ')'
      "
    >
      <download-single
        :my_modal="this.$bvModal"
        :currentAllocation="currentAllocation"
      />
    </b-modal>
    <b-modal
      id="ca_exam"
      hide-footer
      size="xl"
      :title="
        'Input Score for ' +
        allocation.subject_name +
        ' (' +
        allocation.className +
        ')'
      "
    >
      <input-score
        :my_modal="this.$bvModal"
        :allocation="allocation"
        :filter="filter"
        @input-score="showUploaded"
      />
    </b-modal>
    <!-- Download Result Template Modal  -->
    <b-modal
      v-if="allocations.length != ''"
      id="download-combined-subject"
      hide-footer
      :title="
        'Download Sample for ' + allocations[0].className + ' Combined Subjects'
      "
    >
      <combined_subject :my_modal="this.$bvModal" :allocation="allocations" />
    </b-modal>

    <!-- Upload New Result Modal  -->
    <b-modal
      id="upload-result"
      hide-footer
      :title="
        'Upload Result for ' +
        currentAllocation.subject_name +
        ' (' +
        currentAllocation.className +
        ')'
      "
    >
      <upload-single
        :my_modal="this.$bvModal"
        :currentAllocation="currentAllocation"
        @result-uploaded="showUploaded"
      />
    </b-modal>

    <!-- Upload New Result Modal  -->
    <b-modal
      v-if="allocations.length != ''"
      id="upload-combined-subject"
      hide-footer
      :title="
        'Upload Result for ' + allocations[0].className + ' Combined Subjects'
      "
    >
      <upload-combined
        :my_modal="this.$bvModal"
        :allocation="allocations"
        @combined-result-uploaded="showUploaded"
      />
    </b-modal>

    <!-- Upload New Result Modal  -->
    <b-modal id="confirm-delete" hide-footer :title="'Confirm Purge Scores'">
      <div class="main-card card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-body alert alert-warning">
          <form
            action=""
            @submit.prevent="deleteScores"
            enctype="multipart/form-data"
          >
            <h5 class="text-center mb-2">
              This action will
              <strong>DELETE ALL STUDENTS' RECORDS</strong> including
            </h5>
            <ul>
              <li>Scores in result</li>
            </ul>
            <h6>
              This action is IRREVERSIBLE. Do you still want to
              <strong>PURGE SCORES</strong>? if yes,
            </h6>
            <div class="my-3">
              <div class="row">
                <div class="col-12">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Enter Password</span>
                    </div>
                    <input
                      type="password"
                      name=""
                      v-model="form.password"
                      required
                      id=""
                      class="form-control"
                    />
                  </div>
                </div>
              </div>
            </div>
            <div class="container py-0 pt-2 text-right">
              <button type="button" class="btn text-warning" @click="closeMe">
                Cancel
              </button>
              <button class="btn text-white btn-warning" type="submit">
                Purge All
              </button>
            </div>
          </form>
        </div>
      </div>
    </b-modal>

    <!-- Upload New Result Modal  -->
    <b-modal id="upload-ca-exam" hide-footer :title="'Upload CA and Exam Result for ' + allocations[0].className + ' ' + currentAllocation.subject_name
      ">
      <upload-ca-exam :my_modal="this.$bvModal" :allocation="currentAllocation" :caType="caType"
        @ca-exam-uploaded="showUploaded" />
    </b-modal>
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import DownloadCombined from "./DownloadCombined";
import UploadCombined from "./UploadCombined";
import DownloadSingle from "./DownloadSingle";
import UploadSingle from "./UploadSingle";
import UploadCaExam from './UploadCaExam'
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
import InputScore from "./InputScore.vue";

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
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    combined_subject: DownloadCombined,
    "upload-combined": UploadCombined,
    "download-single": DownloadSingle,
    "upload-single": UploadSingle,
    "input-score": InputScore,
    "upload-ca-exam": UploadCaExam
  },
  metaInfo() {
    return {
      title: "EDUMOEST - Result Upload",
    };
  },
  mounted() {
    this.reloadData();
    // this.propsActiveSesTerm = this.$page.props.session_term_id
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      getSubjectLoading: false,
      getClassesLoading: false,
      propsActiveSesTerm: "",
      sesTermAll: "",

      class_descriptions: {},
      classDescName: "",
      regStudents: { data: [] },
      school_id: this.$page.props.auth.school.id,
      filter: {
        sessTermId: "",
        classDescId: "",
        subjectId: "",
        progId: "",
        schoolId: this.$page.props.auth.school.id,
      },
      programmes: {},
      currentAll: {},
      password: "",
      subjects: {},
      info: {},
      form: {},
      duplicates: {},
      allocations: {},
      currentAllocation: {},
      caType: {},
      duplicates: {},
      settings: {},
      allocation: {},
    };
  },

  filters: {
    ca1Count(caCount, index) {
      var scoreCount = 0;
      if (caCount.length > 0) {
        caCount.forEach((cas) => {
          if (cas.ca == null) {
            scoreCount = 0;
          } else {
            scoreCount++;
            // var ca = JSON.parse(cas.ca)
            // if (ca[index].entities.entity1.score != undefined){
            //     scoreCount++;
            // }
          }
        });
        return scoreCount;
      } else {
        return 0;
      }
    },
  },
  methods: {
    getSubjectTeacherAllocation(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("result.admin.uploads.allocation.fetch");
      axios
        // .post(uri, { filters: filters })
        // .then((res) => {
        //   this.allocations = res.data;
        //   this.allocations.forEach((allocation) => {
        //     Object.assign(allocation, {
        //       className:
        //         allocation.class_name +
        //         "  " +
        //         allocation.arm_name.toUpperCase(),
        //     });
        //   });
        // })
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.allocations = res.data;
          if (this.allocations.length) {
            this.allocations.forEach((allocation) => {
              Object.assign(allocation, {
                className:
                  allocation.class_name +
                  "  " +
                  allocation.arm_name.toUpperCase(),
              });
              if (allocation.students.length > 0) {
                allocation.students.forEach((student) => {
                  if (student.mname == null) {
                    Object.assign(student, {
                      fullname: student.lname + "  " + student.fname,
                    });
                  } else {
                    Object.assign(student, {
                      fullname:
                        student.lname +
                        "  " +
                        student.fname +
                        "  " +
                        student.mname,
                    });
                  }
                });
              }
            });
          }
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getCurrentAllocation(data) {
      this.currentAll = data;
    },
    showDetails(id) {
      var info = this.sesTermAll.filter((ele) => {
        return id == ele.id;
      });
      this.info = info[0];
      return this.info;
    },
    getNextPage(k) {
      this.showRegStudents(this.filter, k);
    },
    getAllTerm() {
      this.loading = true;
      axios
        .get(route("api.get_session_term"))
        .then((res) => {
          this.sesTermAll = res.data.data;
          this.showDetails(this.filter.sessTermId);
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getClasses() {
      this.filter.classDescId = "";
      this.getClassesLoading = true;
      axios
        .get(
          "/result/admin/uploads/classes/fetch/" +
            this.filter.progId +
            "/" +
            this.filter.sessTermId
        )
        .then((res) => {
          this.class_descriptions = res.data.data;
          this.class_descriptions.forEach((class_description) => {
            Object.assign(class_description, {
              className:
                class_description.name +
                "  " +
                class_description.armname.toUpperCase(),
            });
          });
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },
    setClassName(id) {
      this.class_descriptions.forEach((class_desc) => {
        if (id == "") {
          this.classDescName = "";
        }
        if (class_desc.class_description_id == id) {
          this.classDescName = class_desc.className;
        }
      });
    },
    getProgramme() {
      this.loading = true;
      axios
        .get("/result/admin/uploads/programme/fetch/" + this.school_id)
        .then((res) => {
          this.programmes = res.data.data;
          this.filter.progId = this.programmes[1].id;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSubject() {
      this.filter.subjectId = "";
      this.getSubjectLoading = false;
      axios
        .post("/result/admin/uploads/subjects/fetch", this.filter)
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
    getCaConfig() {
      axios
        .post(route("result.admin.uploads.marks_configuration"), {
          progId: this.filter.progId,
          sessTerm: this.filter.sessTermId,
        })
        .then((res) => {
          this.settings = res.data[0];
          this.caType = JSON.parse(res.data[0].ca_content);
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        });
    },
    setCurrentAllocation(data) {
      this.currentAllocation = data;
    },
    setAllocation(data) {
      this.allocation = data;
    },
    submitAllSubjectScores() {
      this.$swal({
        icon: "warning",
        title: "Submit All Subject Scores",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(
              route(
                "result.admin.uploads.scoresheet.submit-all-subject-scores"
              ),
              this.allocations
            )
            .then((res) => {
              this.$swal(
                "Success",
                "Subject scores submitted successfully. Waiting for School Portal Administrator's approval",
                "success"
              );
              // toastr["success"]("Scoresheet submitted successfully. Waiting for School Portal Administrator's approval");
              this.getSubjectTeacherAllocation(this.filter);
            })
            .catch((error) => {
              swal("Error", error.response.data.message, "error");
            })
            .finally(() => (this.loading = false));
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    showUploaded(response) {
      this.getSubjectTeacherAllocation(this.filter);
      if (response.data.length) {
        this.duplicates = response.data.filter((element) => {
          return element.duplicate;
        });
      }
    },
    searchSubjectAllocation() {
      this.getSubjectTeacherAllocation(this.filter);
      this.getCaConfig();
    },

    deleteScores() {
      var allocation = this.currentAll;
      if (this.form.password != "") {
        this.$swal({
          icon: "warning",
          title: "Clear Uploaded Scores",
          text: "Are you sure you want to perform this operation?",
          type: "warning",
          showCancelButton: true,
          confirmButtonText: "Yes Continue!",
          cancelButtonText: "No, Exit!",
          cancelButtonColor: "#d92550",
          showCloseButton: true,
          showLoaderOnConfirm: true,
        }).then((result) => {
          if (result.value) {
            this.loading = true;
            axios
              .post(route("result.admin.uploads.clear_scores"), {
                result: allocation.result,
                class: allocation.class_name + " " + allocation.arm_name,
                subject: allocation.subject_name,
                progName: allocation.prog_name,
                sessName: allocation.sesname,
                termName: allocation.term_name,
                id: allocation.id,
                schoolId: this.school_id,
                session_term_id: allocation.session_term_id,
                class_description_id: allocation.class_description_id,
                password: this.form.password,
              })
              .then((res) => {
                toastr.success("Operation Successful", "success");
                this.getPaginatedStudents(this.filters);
                this.closeMe();
              })
              .catch((err) => {
                this.loading = false;
                toastr.error("Incorrect Password Supplied", "error");
              })
              .finally(() => {
                this.loading = false;
              });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
        });
      }
    },
    closeMe() {
      this.$bvModal.hide("confirm-delete");
    },
    downloadCAExamExcel() {
      axios({
        url: route('result.admin.uploads.combined_ca_exam'),
        method: 'post',
        data: {
          progId: this.currentAllocation.prog_id,
          classId: this.currentAllocation.class_description_id,
          classname: this.currentAllocation.className,
          progName: this.currentAllocation.prog_name,
          data: this.currentAllocation,
          category: 'Combined CA & Exam',
          caData: this.caType,
          displayName: this.displayName,
          sessTerm: this.allocations[0].session_term_id,
          school_id: this.$page.props.auth.school.id,
          exam_max: this.settings.exam_max_score
        },
        responseType: 'blob',
      }).then((response) => {
        var fileURL = window.URL.createObjectURL(new Blob([response.data]));
        var fileLink = document.createElement('a');

        fileLink.href = fileURL;
        fileLink.setAttribute('download', this.currentAllocation.sesname + ' - ' + this.currentAllocation.term_name + '_' + this.currentAllocation.className + '_'
                     + this.currentAllocation.subject_name + '_' + this.$page.props.auth.school.school_name + '_ca_and_exam_result.xlsx');
        document.body.appendChild(fileLink);

        fileLink.click();
      });
    },
    reloadData() {
      this.getAllTerm();
      this.getSubjectTeacherAllocation();
      this.getProgramme();
    },
  },
  beforeCreate() {
    this.loading = true;
    axios
      .get(route("api.get_active_term"))
      .then((res) => {
        this.st_active = res.data.data.id;
        this.filter.sessTermId = res.data.data.id;

        //this.session_term = res.data.session + ' - ' + res.data.term;
      })
      .catch((err) => {
        swal("Error", "Unable to fetch active session-term", "error");
      })
      .finally(() => {
        this.loading = false;
      });
  },
  computed: {
    filteredStudents: function () {
      return this.regStudents.data.filter((student) => {
        return student.fullname
          .toLowerCase()
          .match(this.filter.search.toLowerCase());
      });
    },
  },
  watch: {
    "filter.progId": function () {
      this.getSubjectTeacherAllocation(this.filter);
      this.getCaConfig();
      this.getClasses();
    },

    "filter.sessTermId": function () {
      this.getSubjectTeacherAllocation(this.filter);
    },
  },
};
</script>
<style scoped>
.profile {
  color: #16181b !important;
}

.profile:hover {
  text-decoration: none !important;
}

.img {
  width: 40px;
  height: 40px;
}
</style>
