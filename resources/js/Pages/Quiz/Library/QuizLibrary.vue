<template>
  <div>
    <div class="main-card mb-4 card">
      <VueElementLoading
        :active="schemeLoading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header">
        <i class="header-icon pe-7s-calculator icon-gradient bg-plum-plate"></i
        >Quiz Bank
      </div>
      <div class="card-body">
        <div
          class="row mb-4"
          style="border-bottom: 1px solid #dddddd !important"
        >
          <div class="col-md-3">
            <div class="card mb-3 widget-content" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">Total</div>
                  <div class="widget-subheading">Quiz</div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                    <span> {{ groupedScheme.length }} </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card mb-3 widget-content" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">Average</div>
                  <div class="widget-subheading">Participation</div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                    <span v-if="groupedScheme.length > 0">{{
                      averageParticipation
                    }}</span>
                    <span v-else>0</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card mb-3 widget-content" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">Average</div>
                  <div class="widget-subheading">Quiz / Topic</div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                    <span v-if="groupedScheme.length > 0">{{ quizCat }}</span>
                    <span v-else>0</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card mb-3 widget-content" style="height: 80px">
              <div class="widget-content-wrapper">
                <div class="widget-content-left">
                  <div class="widget-heading">Average Ratings</div>
                  <div>
                    <rate
                      :length="5"
                      :value="stats.averageRate"
                      :readonly="true"
                      class="ratingstyle"
                    />
                  </div>
                </div>
                <div class="widget-content-right">
                  <div class="widget-numbers text-success">
                    <span v-if="groupedScheme.length > 0">{{ avr }}</span>
                    <span v-else>0</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Term</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.sessTermId"
                >
                  <option value="">-- Select Term --</option>
                  <option
                    v-for="term in sesTermAll"
                    :key="term.id"
                    :value="term.id"
                  >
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
                <select
                  class="form-control custom-select"
                  v-model="filter.progId"
                  @change="getClasses(filter.progId)"
                >
                  <option value="">--Select Programme--</option>
                  <option
                    v-for="prog in school_programmes"
                    :key="prog.id"
                    :value="prog.id"
                  >
                    {{ prog.name }}
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-2 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getClassesLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>Class</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.classDescId"
                  @change="getSubject(filter.classDescId)"
                >
                  <option value="">-- Select Class --</option>
                  <option
                    v-for="class_desc in class_descriptions"
                    :key="class_desc.id"
                    :value="class_desc.id"
                  >
                    {{ class_desc.name }}
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getSubjectLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>Subject</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.subjectId"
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

            <div class="col-md-1 mb-2 d-flex align-items-center">
              <button
                class="btn btn-sm btn-alternate btn-block"
                @click="fetchScheme"
              >
                FETCH
              </button>
            </div>
          </div>

          <div
            class="alert alert-warning text-center"
            v-if="
              !filter.sessTermId ||
              !filter.progId ||
              !filter.subjectId ||
              !filter.classDescId
            "
          >
            <i class="fas fa-info-circle"></i>
            <b>Select all filters to fetch the quiz</b>
          </div>
          <div v-else>
            <div class="row">
              <div class="col-md-12">
                <div
                  class="col-md-2 btn-actions-pane-right mb-4"
                  v-if="groupedScheme.length > 0"
                >
                  <button
                    type="button"
                    tabindex="0"
                    class="btn font-weight-bold btn-sm btn-primary btn-block p-2"
                    style="font-size: 15px"
                    @click="$bvModal.show('add-quiz')"
                  >
                    Quiz Settings For All
                  </button>
                </div>
                <table
                  class="table table-responsive-sm table-sm scheme-table table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th width="1%" rowspan="2">Week</th>
                      <th width="3%" rowspan="2">Topic</th>
                      <th width="3%" rowspan="2">Subtopic</th>
                      <th width="3%" rowspan="2">No.of Questions</th>
                      <!-- <th width="3%" rowspan="2">Stat.</th> -->
                      <th width="3%" rowspan="2">Rating</th>
                      <th width="0.2%" rowspan="2">Status</th>
                      <th width="0.2%" rowspan="2">Action</th>
                    </tr>
                  </thead>

                  <tbody>
                    <template v-for="(scheme, i) in groupedScheme">
                      <tr
                        v-if="
                          i == 0 ||
                          scheme.week_name !== groupedScheme[i - 1].week_name ||
                          scheme.topic_reference_id !==
                            groupedScheme[i - 1].topic_reference_id
                        "
                        :key="i"
                      >
                        <td
                          v-if="
                            i == 0 ||
                            scheme.week_name !== groupedScheme[i - 1].week_name
                          "
                        >
                          {{ scheme.week_name }}
                        </td>
                        <td v-else></td>
                        <!-- <td>{{ week.period }}</td> -->

                        <td>
                          <div class="d-flex" v-if="scheme.topic != null">
                            <span>
                              {{ scheme.topic }}
                            </span>
                          </div>
                        </td>
                        <td>{{ scheme.subtopic }}</td>
                        <!-- <td>{{ week.starter }}</td> -->
                        <td>
                          {{ scheme.subtopic ? scheme.question_count : "" }}
                        </td>
                        <!-- <td>Stat</td> -->
                        <td>
                          <div
                            v-if="scheme.subtopic != null"
                            class="widget-content-wrapper"
                          >
                            <div class="widget-content-left">
                              <div>
                                <rate
                                  :length="5"
                                  :value="stats.averageRate"
                                  :readonly="true"
                                  class="ratingstyle"
                                />
                              </div>
                            </div>
                            <!-- <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                          <span v-if="groupedScheme.length > 0">{{ avr }}</span>
                                          <span v-else>0</span>
                                        </div>
                                      </div> -->
                          </div>
                          <div v-else></div>
                        </td>
                        <td>
                          <div
                            v-if="scheme.subtopic != null"
                            class="ml-1 badge badge-pill badge-success badge-success"
                            :class="{
                              'badge-success': scheme.status == 'active',
                              'badge-info': scheme.status == 'inactive',
                            }"
                          >
                            <span v-if="scheme.status == 'active'"> LIVE</span>
                            <span v-if="scheme.status == 'inactive'"
                              >NOT LIVE</span
                            >
                          </div>
                          <div v-else class=""></div>
                        </td>
                        <td>
                          <div
                            class="btn-actions-pane-right text-capitalize actions-icon-btn"
                            v-if="scheme.subtopic != null"
                          >
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('edit-quiz');
                                  setCurrentQuiz(scheme);
                                "
                              >
                                <i
                                  class="pe-7s-pen icon-gradient bg-info mr-2"
                                ></i>
                                <span>Manage Quiz</span>
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="
                                  scheme.status == 'inactive' &&
                                  scheme.question_count > 4
                                "
                                @click="changeQuizStatus(scheme, 'active')"
                              >
                                <i
                                  class="pe-7s-paper-plane icon-gradient bg-success mr-2"
                                ></i>
                                <span>Set to Live</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="scheme.status == 'active'"
                                @click="changeQuizStatus(scheme, 'inactive')"
                              >
                                <i
                                  class="pe-7s-close-circle icon-gradient bg-danger mr-2"
                                ></i>
                                <span>Remove from Live</span>
                              </button>

                              <inertia-link
                                v-if="scheme.subtopic !== '' && scheme.quiz_id"
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                :href="
                                  '/quiz/admin/manage-question/' +
                                  scheme.quiz_id
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-info mr-2"
                                ></i>
                                <span>Manage Questions</span>
                              </inertia-link>

                              <inertia-link
                                v-if="scheme.subtopic !== '' "
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i
                                  class="pe-7s-news-paper icon-gradient bg-alternate mr-2"
                                ></i>
                                <span>View/Print Report</span>
                              </inertia-link>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                      <tr v-else :key="'scheme' + i">
                        <td></td>

                        <td></td>
                        <td>{{ scheme.subtopic }}</td>
                        <td>
                          {{ scheme.subtopic ? scheme.question_count : "" }}
                        </td>
                        <!-- <td>Stat</td> -->
                        <td>
                          <div
                            v-if="scheme.subtopic != null"
                            class="widget-content-wrapper"
                          >
                            <div class="widget-content-left">
                              <div>
                                <rate
                                  :length="5"
                                  :value="stats.averageRate"
                                  :readonly="true"
                                  class="ratingstyle"
                                />
                              </div>
                            </div>
                            <!-- <div class="widget-content-right">
                                        <div class="widget-numbers text-success">
                                          <span v-if="groupedScheme.length > 0">{{ avr }}</span>
                                          <span v-else>0</span>
                                        </div>
                                      </div> -->
                          </div>
                          <div v-else></div>
                        </td>
                        <td>
                          <div
                            v-if="scheme.subtopic != null"
                            class="ml-1 badge badge-pill badge-success badge-success"
                            :class="{
                              'badge-success': scheme.status == 'active',
                              'badge-info': scheme.status == 'inactive',
                            }"
                          >
                            <span v-if="scheme.status == 'active'"> LIVE</span>
                            <span v-if="scheme.status == 'inactive'"
                              >NOT LIVE</span
                            >
                          </div>
                          <div v-else class=""></div>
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
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('edit-quiz');
                                  setCurrentQuiz(scheme);
                                "
                              >
                                <i
                                  class="pe-7s-pen icon-gradient bg-info mr-2"
                                ></i>
                                <span>Manage Quiz</span>
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="
                                  scheme.status == 'inactive' &&
                                  scheme.question_count > 4
                                "
                                @click="changeQuizStatus(scheme, 'active')"
                              >
                                <i
                                  class="pe-7s-paper-plane icon-gradient bg-success mr-2"
                                ></i>
                                <span>Set to Live</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="scheme.status == 'active'"
                                @click="changeQuizStatus(scheme, 'inactive')"
                              >
                                <i
                                  class="pe-7s-close-circle icon-gradient bg-danger mr-2"
                                ></i>
                                <span>Remove from Live</span>
                              </button>

                              <inertia-link
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                :href="
                                  '/quiz/admin/manage-question/' +
                                  scheme.quiz_id
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-info mr-2"
                                ></i>
                                <span>Manage Questions</span>
                              </inertia-link>

                              <inertia-link
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i
                                  class="pe-7s-news-paper icon-gradient bg-alternate mr-2"
                                ></i>
                                <span>View/Print Report</span>
                              </inertia-link>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </template>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <br />
        <br />
      </div>
    </div>

    <!-- Edit quiz Details  -->
    <b-modal id="edit-quiz" hide-footer size="md">
      <template v-slot:modal-title>
        Add/Edit Quiz for <b>{{ currentQuiz.subtopic }}</b>
      </template>

      <createName
        :my_modal="this.$bvModal"
        @quizUpdated="showAdded"
        :quiz="currentQuiz"
      />
    </b-modal>

    <!-- Edit quiz Details  -->
    <b-modal id="add-quiz" hide-footer size="md">
      <template v-slot:modal-title> Add/Edit Quiz for <b></b> </template>

      <CreateQuizNameForAllVue
        :my_modal="this.$bvModal"
        @quizForAll="showAddedQuiz"
        :quiz="groupedScheme"
      />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import rate from "vue-rate";
import toastr from "toastr";
import swal from "sweetalert";
import "vue-rate/dist/vue-rate.css";
import createName from "../Create/CreateName";
import CreateQuizNameForAllVue from "../Create/CreateQuizNameForAll";

import Vue from "vue";
Vue.use(rate);
// import Pagination from "@/AppLayouts/Components/Pagination.vue";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  components: {
    VueElementLoading,
    createName,
    CreateQuizNameForAllVue,
    // Pagination,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data() {
    return {
      Loading: false,
      quizzes: { data: [] },
      categories: [],
      sesterm: [],
      stats: {},
      averageParticipation: 0,
      avr: 0,
      quizCat: 0,

      filter: {
        classDescId: "",
        term_id: "",
        subjectId: "",
        progId: "",
        sessTermId: "",
      },
      session: {},
      currentPg: "",
      currentPg2: "",
      currentQuiz: {},
      currentQuizForAll: {},
      showCreatedBy: false,

      sesTermAll: "",
      school_programmes: {},
      class_descriptions: {},
      groupedScheme: {},
      subjects: {},
      getClassesLoading: false,
      getSubjectLoading: false,
      schemeLoading: false,
    };
  },
  methods: {
    getMessage(action, items) {
      const actionMap = {
        createSuccess: "Successfully created " + items.join(", "),
      };

      return actionMap[action] || "Operation Successful";
    },

    // Get all Term
    getAllTerm() {
      this.loading = true;
      let url = this.route("quiz.admin.get_all_term");
      axios
        .get(url)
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

    //Get all Programmes
    getSchoolProgrammes() {
      let url = this.route("quiz.admin.getAllProgrammes");
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
      });
    },

    getClasses() {
      this.filter.classDescId = "";
      this.getClassesLoading = true;

      axios
        .get("/quiz/admin/classes/" + this.filter.progId)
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
      this.filter.subjectId = "";
      this.getSubjectLoading = true;
      axios
        .get("/quiz/admin/programme-subjects/" + this.filter.progId)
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

    //func to get scheme
    getScheme(filters = null, url = false) {
      this.schemeLoading = true;
      this.getData();
      let uri = url ? url : this.route("quiz.admin.library.scheme_of_work");
      axios
        .post(uri, { filters: filters })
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
      this.getScheme(this.filter);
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

    reloadData() {
      this.getAllTerm();
      this.getSchoolProgrammes();
    },

    searchData() {
      this.allquiz(this.filter);
      this.Statistics(this.filter);
    },
    getNextPage(k) {
      this.allquiz(this.filter, k);
      this.currentPg = k;
      this.currentPg2 = k;
    },
    showAdded() {
      this.getScheme(this.filter, this.currentPg);
    },

    showAddedQuiz() {
      this.getScheme(this.filter, this.currentPg2);
    },

    setCurrentQuiz(scheme) {
      this.currentQuiz = scheme;
    },

    setCurrentQuizForAll(scheme) {
      this.currentQuizForAll = scheme;
    },

    submitQuizScores() {
      this.$swal({
        icon: "warning",
        title: "Submit all pending quiz scores",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.Loading = true;
          let uri = url ? url : this.route("quiz.admin.submit_pending");
          axios
            .post(uri, this.filter)
            .then(() => {
              toastr["success"](this.getMessage("SuccessMessage"), "Success");
              this.allquiz(this.filter);
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.Loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.Loading = false;
        }
      });
    },
    //change style status
    // changeQuizStatus(quiz, status) {
    //   this.Loading = true;
    //   this.$swal({
    //     icon: "warning",
    //     title: "Change Quiz Status",
    //     text: "Are you sure you want to perform this operation?",
    //     showCancelButton: true,
    //     confirmButtonText: "Yes Continue!",
    //     cancelButtonText: "No, Exit!",
    //     cancelButtonColor: "#d92550",
    //     showCloseButton: true,
    //   }).then((result) => {
    //     if (result.value && quiz.question_count > 4) {
    //       axios
    //         .get(
    //           "/quiz/admin/manage_status?id=" +
    //             quiz.id +
    //             "&status=" +
    //             status
    //         )
    //         .then(() => {
    //           toastr["success"]("Success", "Success");
    //           this.getScheme(this.filter);
    //         })
    //         .catch((error) => {
    //           this.$swal("Error", error, "error");
    //           this.Loading = false;
    //         });
    //     } else {
    //       this.$swal("Cancelled", "Operation Cancelled", "info");
    //       this.Loading = false;
    //     }
    //   });
    // },

    changeQuizStatus(scheme, status) {
      this.Loading = true;
      this.$swal({
        icon: "warning",
        title: "Change Quiz Status",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value && scheme.question_count > 4) {
          axios
            .get("/quiz/admin/manage_status", {
              params: {
                id: scheme.quiz_id,
                status: status,
              },
            })
            .then((res) => {
              toastr["success"]("Success", "Success");
              this.getScheme(this.filter);
            })
            .catch((error) => {
              this.$swal("Error", error.message, "error");
              this.Loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.Loading = false;
        }
      });
    },

    Statistics(filters = null, url = false) {
      this.Loading = true;
      let uri = url ? url : "/quiz/admin/get/stats";
      axios
        .post(
          uri,
          { filters: filters },
          {
            params: {
              school_id: this.school_id,
            },
          }
        )
        .then((res) => {
          this.stats = res.data;
          this.avr = Math.floor(this.stats.averageRate);
          this.averageParticipation = Math.ceil(
            this.stats.averageParticipation
          );
          this.quizCat = Math.round(this.stats.quizCat);
          // Number(res.data);
          // console.log(typeof this.stats.averageRate);
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.Loading = false;
        });
    },
  },
  watch: {
    "filter.progId": function () {
      this.getClasses();
    },

    "filter.cid": function () {
      this.allquiz(this.filter);
      this.Statistics(this.filter);
    },
    "filter.stid": function () {
      this.allquiz(this.filter);
      this.Statistics(this.filter);
    },
  },
  mounted() {
    this.reloadData();
    this.filter.sessTermId = this.$page.props.active_session.term_id;
  },
};
</script>

<style scoped>
.ratingstyle .Rate__star {
  padding: 0 !important;
}
</style>
