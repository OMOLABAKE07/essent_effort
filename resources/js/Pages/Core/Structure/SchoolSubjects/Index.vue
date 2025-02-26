<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <div class="col-md-12 col-lg-12 col-xl-12">
          <VueElementLoading
            :active="programmeLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                School Curriculum
              </div>
            </div>

            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Classes</span>
                    </div>
                    <select
                      class="custom-select form-control"
                      v-model="progid"
                      @change="getProgrammeSubject(progid)"
                    >
                      <option value>-- Choose --</option>
                      <option
                        v-for="program in programmes"
                        :key="program.id"
                        :value="program.id"
                      >
                        {{ program.name }}
                      </option>
                    </select>
                  </div>
                </div>

                <div
                  class="col-md-12 mb-3 p-4 table-info w-100"
                  v-if="searchStatus"
                >
                  <input
                    autocomplete="off"
                    type="text"
                    v-model="query"
                    @keyup="searchSubject"
                    class="form-control input-circle-right"
                    placeholder="Search and Add Subjects here!!!"
                  />
                  <!-- @keyup.enter="searchedSubject" -->
                  <div
                    class="panel-footer bg-light"
                    v-if="programme_subject.length"
                    style="position: absolute; z-index: 1000"
                  >
                    <ul class="list-group">
                      <li
                        class="list-group-item"
                        id="hover"
                        v-for="subj in programme_subject"
                        :key="subj.id"
                        @click="getCurrent(subj)"
                      >
                        {{ subj.subject_code }} - {{ subj.subject_name }}
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg" style="overflow-x: scroll">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <table
                  class="table table-sm table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Subject Code</th>
                      <th>Subject</th>
                      <th width="20%">Unit</th>
                      <th width="20%">Pass Mark</th>
                      <th>Status</th>
                      <th>Is Bece Subject Status</th>
                      <th>Delete</th>
                      <th>Toggle IS Bece Subject</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(subject, index) in current" :key="subject.id">
                      <td>{{ index + 1 }}</td>
                      <td>{{ subject.subject_code }}</td>
                      <td>{{ subject.subject_name }}</td>
                      <td>
                        <input
                          type="number"
                          class="form-control mx-0"
                          style="width: 50% !important"
                          v-model="subject.unit"
                          readonly
                        />
                      </td>
                      <td>
                        <input
                          type="number"
                          class="form-control mx-0"
                          style="width: 50% !important"
                          v-model="subject.pass_mark"
                          readonly
                        />
                      </td>
                      <td>
                        <div class="mb-2 mr-2 badge badge-pill badge-success">
                          {{ subject.sps_status }}
                        </div>
                      </td>
                      <td>
                        <div class="mb-2 mr-2">
                          <strong>
                            {{ subject.is_bece_subject }}
                          </strong>
                        </div>
                      </td>
                      <td class="text-center">
                        <i
                          class="text-danger fa fa-trash fa-1x"
                          @click="removeRec(index, subject.school_prog_subj_id)"
                          style="cursor: pointer"
                          v-if="
                            has_permission(
                              'core.structure.school.curriculum.delete'
                            )
                          "
                        ></i>
                      </td>
                      <td>
                        <toggle-button
                          :value="subject.is_bece_subject === 'yes'"
                          @change="
                            toggleIsBeceSubject(
                              subject.is_bece_subject === 'yes' ? 'no' : 'yes',
                              subject.school_prog_subj_id,
                              subject
                            )
                          "
                          :labels="{ checked: 'Yes', unchecked: 'No' }"
                          :color="{ checked: '#7DCE94', unchecked: '#82C7EB' }"
                          :width="80"
                        />
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card-footer text-right float-right">
              <b-row>
                <b-col lg="12" v-if="submitButton">
                  <button
                    type="button"
                    tabindex="0"
                    class="btn btn-primary btn-sm"
                    @click="saveSubject()"
                    v-if="current"
                  >
                    <span>Save All</span>
                  </button>
                </b-col>
              </b-row>
            </div>
          </div>
        </div>
      </div>

      <!-- create gateway modal -->
      <b-modal id="create-subject" hide-footer title="Update Subject">
        <CreateSubject
          :my_modal="this.$bvModal"
          :division="division"
          @subject-created="getPaginatedSubject(filter)"
        />
      </b-modal>

      <b-modal id="edit-subject" hide-footer title="Update Subject">
        <EditSubject
          :my_modal="this.$bvModal"
          :subject="current"
          @updated="getPaginatedSubject(filter)"
        />
      </b-modal>

      <b-modal id="add-group-subject" hide-footer title="Update Subject">
        <AddGroupSubject
          :my_modal="this.$bvModal"
          :subject="current"
          :programmes="programmes"
          @groupUpdated="getGroupSubject(filter)"
        />
      </b-modal>

      <b-modal id="edit-group-subject" hide-footer title="Update Subject">
        <EditGroupSubject
          :my_modal="this.$bvModal"
          :currentGroup="current"
          :programmes="programmes"
          @groupEdited="getGroupSubject(filter)"
        />
      </b-modal>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import CreateSubject from "./Partials/Create";
import EditSubject from "./Partials/Edit";
import AddGroupSubject from "./Partials/add-group-subject.vue";
import EditGroupSubject from "./Partials/edit-group-subject.vue";
import { ToggleButton } from "vue-js-toggle-button";

// import GroupSubject from './GroupSubject'
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);

export default {
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
    CreateSubject,
    EditSubject,
    AddGroupSubject,
    EditGroupSubject,
    ToggleButton,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Subject Manager",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",
    filters: {},
    programmes: {},
    programmeLoading: false,
    programme_subject: [],
    progid: {},
    programme_id: {},
    current: {},
    groupSubject: {},
    searchStatus: "",
    query: "",
    loading: false,
    subjectLoading: false,
    subjects: { data: {} },
    submitButton: false,
    division: [],
  }),
  props: {},
  methods: {
    toggleIsBeceSubject(is_bece_subject, id, subject) {
      const previousState = subject.is_bece_subject;

      this.filters.is_bece_subject = is_bece_subject;
      this.filters.id = id;

      this.$swal({
        icon: "info",
        title: "Are You Sure?",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes, Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.isConfirmed) {
          this.loading = true;
          axios
            .post(
              this.route(
                "core.structure.programme_subject.set_is_bece_subject"
              ),
              this.filters
            )
            .then(() => {
              toastr["success"]("Operation Successful", "Success");
              this.getProgrammeSubject(this.progid);
            })
            .catch((err) => {
              console.error("Error:", err);
              subject.is_bece_subject = previousState;
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          subject.is_bece_subject = previousState;
          this.getProgrammeSubject(this.progid);
        }
      });
    },
    setCurrent(subject) {
      this.current = subject;
    },
    // removeRec(id, school_subject_id) {
    //   axios
    //   .post(this.route("core.structure.programme_subject.remove"), { school_subject_id:school_subject_id })
    //   .then(res=>{
    //     this.groupSubject = res.data;
    //     this.loading = false;
    //   })
    //   .catch(err=>{
    //     this.loading = false;

    //   })
    //   this.current.splice(id, 1);
    // },
    getGroupSubject() {
      this.loading = true;
      axios
        .post(this.route("core.structure.subjectGroup.get"), {
          programme_id: this.progid,
        })
        .then((res) => {
          this.groupSubject = res.data;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        });
    },
    removeRec(id, school_subject_id) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Remove Subject",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              this.route(
                "core.structure.programme_subject.remove_school_subject"
              ),
              { school_subject_id: school_subject_id }
            )
            .then(() => {
              toastr["success"]("Operation Successful", "Success");
              this.current.splice(id, 1);
              this.loading = false;
            })
            .catch((error) => {
              console.log();
              this.$swal("Error", error.response.data.message, "info");
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    DeleteGroup() {},

    saveSubject() {
      // return console.log(this.current);
      this.programmeLoading = true;
      let uri = this.route(
        "core.structure.programme_subject.store_school_subject"
      );
      axios
        .post(uri, {
          qry: this.current,
          progid: this.progid,
          school_id: this.$page.props.auth.school.id,
        })
        .then((res) => {
          this.programmeLoading = false;
          this.submitButton = false;
          toastr.success("Subject Added Successfully");
        })
        .catch((err) => {
          toastr.error("record not found");
          this.programmeLoading = false;
        });
    },
    saveSubjectCategories() {
      this.loading = true;
      let uri = this.route("core.structure.programme_subject.category");
      axios
        .post(uri, this.subjects)
        .then((res) => {
          this.loading = false;
          toastr.success("Subject Catgory Added Successfully");
        })
        .catch((err) => {
          toastr.error("record not found");
          this.loading = false;
        });
    },
    getCurrent(rec) {
      // return console.log(rec)
      rec.unit = 4;
      rec.pass_mark = 40;
      rec.sps_status = "COMPULSORY";
      var status = false;

      this.current.forEach((cur) => {
        if (cur.subject_code == rec.subject_code) status = true;
      });
      if (!status) {
        this.current.push(rec);
        this.submitButton = true;
      } else toastr["error"]("record already exist", "Error");
      this.programme_subject = [];
      this.query = "";
    },
    searchedSubject() {
      this.loading = true;
      let uri = this.route("core.structure.subjects.searchsubject");
      axios
        .post(uri, { qry: this.query })
        .then((res) => {
          if (res.data[0]) {
            // Object.assign(res.data[0], {unit:2})
            this.current.push(res.data[0]);
          }
          this.query = "";
          this.subjects = [];
          this.loading = false;
        })
        .catch((err) => {
          toastr["error"]("record not found", "Error");
        });
    },
    searchSubject() {
      this.loading = true;

      if (this.query != "") {
        let uri = this.route("core.structure.subjects.searchsubject");
        axios
          .post(uri, { qry: this.query, programme_id: this.progid })
          .then((res) => {
            this.programme_subject = res.data.data;
            this.loading = false;
          })
          .catch((err) => {
            toastr["error"]("record not found", "Error");
          });
      }
      this.loading = false;
      this.programme_subject = [];
    },

    getPaginatedSubject(filters = null, url = false) {
      this.subjectLoading = true;
      let uri = url ? url : this.route("core.structure.subjects.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.subjects = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.subjectLoading = false;
        });
    },
    getAllSchoolProgrammes() {
      this.loading = true;
      let uri = this.route("api.school_programme", {
        school_id: this.$page.props.auth.school.id,
      });
      axios
        .get(uri)
        .then((res) => {
          if (res.data.status) {
            this.programmes = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getProgrammeSubject(programme_id) {
      this.searchStatus = false;
      this.current = [];
      this.programme_subject = [];
      this.query = "";
      if (this.progid != "") {
        this.searchStatus = true;
      }
      this.programmeLoading = true;
      let uri = this.route("api.getSchoolProgrammeSubject", {
        programme_id: programme_id,
      });
      axios
        .get(uri)
        .then((res) => {
          this.programmeLoading = false;
          if (res.data.status) {
            this.current = res.data.data;
          }
        })
        .catch((err) => {
          this.programmeLoading = false;
        })
        .finally(() => {
          this.programmeLoading = false;
        });
    },
    removeSubject(d) {},
    done() {},
    getNextPage(k) {
      this.getPaginatedSubject(this.filters, k);
    },
    getDivision() {
      axios
        .get(this.route("api.divisions"))
        .then((res) => {
          this.division = res.data;
        })
        .catch((err) => {});
    },
  },
  watch: {},
  mounted() {
    this.getPaginatedSubject();
    this.getAllSchoolProgrammes();
    this.getDivision();
  },
};
</script>