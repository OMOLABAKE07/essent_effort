<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <div class="col-md-5 col-lg-5 col-xl-5">
          <VueElementLoading
            :active="subjectLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Subject
              </div>
              <div
                class="btn-actions-pane-right actions-icon-btn"
                v-if="has_permission('core.structure.subjects.create')"
              >
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                >
                  <span slot="button-content"
                    ><font-awesome-icon icon="th"
                  /></span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-subject')"
                    >
                      <i class="dropdown-icon lnr-inbox"> </i
                      ><span>Add Subject</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="col-md-12 my-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Division</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.div_id"
                  @change="getPaginatedSubject(filters)"
                >
                  <option value="">-- choose one --</option>
                  <option
                    v-for="(d, i) in division.data"
                    :key="i"
                    :value="d.id"
                  >
                    {{ d.name }}
                  </option>
                </select>
              </div>
            </div>
            <table
              class="align-middle mb-0 table table-borderless table-striped table-hover"
              v-if="subjects.data.length"
            >
              <thead>
                <tr>
                  <th width="5%">#</th>
                  <th width="8%">Subject Code</th>
                  <th width="20%">Subject Name</th>
                  <!-- <th width="10%">Status</th> -->
                  <th width="10%">Category</th>
                  <th width="10%">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(dt, index) in subjects.data" :key="index">
                  <td class="text-center text-muted">{{ index + 1 }}</td>
                  <td>{{ dt.subject_code }}</td>
                  <td>{{ dt.subject_name }}</td>
                  <!-- <td class="text-center">
                      <div class="ml-1 badge badge-pill badge-success badge-success"
                            :class="{ 'badge-success': dt.status == 'active',
                                    'badge-warning': dt.status == 'inactive' }">{{dt.status}}</div>
                    </td> -->
                  <td class="text-center">
                    <select
                      class="custom-select form-control"
                      v-model="dt.category"
                    >
                      <option value>-- Choose --</option>
                      <option value="Science">Science</option>
                      <option value="Humanities">Humanities</option>
                      <option value="Business">Business</option>
                      <option value="Technology">Technology</option>
                      <option value="General">General</option>
                      <option value="Elective">Elective</option>
                    </select>
                  </td>
                  <td class="text-center">
                    <div
                      class="btn-actions-pane-right actions-icon-btn"
                      v-if="has_permission('core.structure.subjects.update')"
                    >
                      <b-dropdown
                        toggle-class="btn-icon btn-icon-only"
                        variant="link"
                        right
                      >
                        <span slot="button-content"
                          ><font-awesome-icon icon="th"
                        /></span>
                        <div>
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="showEdit(dt)"
                          >
                            <i class="dropdown-icon lnr-inbox"> </i
                            ><span>Edit Subject</span>
                          </button>
                        </div>
                        <!-- <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                            @click="removeSubject(dt)">
                              <i class="dropdown-icon lnr-inbox"> </i
                                ><span>Delete Subject</span>
                            </button>
                          </div> -->
                      </b-dropdown>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
            <div class="alert alert-info shadow-sm" v-else>
              <h4>No records found.</h4>
            </div>
            <div class="card-footer">
              <pagination
                :links="subjects.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
            <b-col lg="12 text-right mb-3">
              <button
                type="button"
                tabindex="0"
                class="btn btn-primary btn-sm"
                @click="saveSubjectCategories()"
              >
                <span>Save All</span>
              </button>
            </b-col>
          </div>
        </div>
        <div class="col-md-7 col-lg-7 col-xl-7">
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
                Class Subject
              </div>

              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                >
                  <!-- <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span> -->
                  <div>
                    <!-- <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-single-parent')"
                    >
                      <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                      <span>Print Curriculum</span>
                    </button> -->
                  </div>
                </b-dropdown>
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
                      <th
                        v-if="has_permission('core.structure.subjects.delete')"
                      >
                        Delete
                      </th>
                      <th v-else></th>
                      <th
                        v-if="
                          progid === 4 &&
                          has_permission('core.structure.subjects.bece.toggle')
                        "
                      >
                        Is Bece Subject Status
                      </th>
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
                        />
                      </td>
                      <td>
                        <input
                          type="number"
                          class="form-control mx-0"
                          style="width: 50% !important"
                          v-model="subject.pass_mark"
                        />
                      </td>
                      <td>
                        <div class="mb-2 mr-2 badge badge-pill badge-success">
                          Approved
                        </div>
                      </td>
                      <!-- <td v-if="progid === 4">
                        <div class="mb-2 mr-2">
                          <strong>
                            {{ subject.is_bece_subject }}
                          </strong>
                        </div>
                      </td> -->
                      <td class="text-center">
                        <i
                          class="text-danger fa fa-trash fa-1x"
                          @click="removeRec(index)"
                          style="cursor: pointer"
                          v-if="
                            has_permission('core.structure.subjects.delete')
                          "
                        ></i>
                      </td>
                      <td
                        v-if="
                          progid === 4 &&
                          has_permission('core.structure.subjects.bece.toggle')
                        "
                      >
                        <!--  -->
                        <toggle-button
                          :value="subject.is_bece_subject === 'yes'"
                          @change="
                            toggleIsBeceSubject(
                              subject.is_bece_subject === 'yes' ? 'no' : 'yes',
                              subject.id,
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
                <b-col lg="12">
                  <button
                    type="button"
                    tabindex="0"
                    class="btn btn-primary btn-sm"
                    @click="saveSubject()"
                    v-if="
                      searchStatus &&
                      has_permission('core.structure.subjects.update')
                    "
                  >
                    <span>Save All</span>
                  </button>
                </b-col>
              </b-row>
            </div>
          </div>
        </div>
        <!-- Group Subject -->
        <div class="col-md-7 col-lg-7 col-xl-7">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Subject Group
              </div>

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
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('add-group-subject')"
                    >
                      <i
                        class="pe-7s-plus icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add Subject Group</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>

            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Program</span>
                    </div>
                    <select
                      class="custom-select form-control"
                      v-model="progid"
                      @change="getGroupSubject(progid)"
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
                      <th width="5%">#</th>
                      <th width="11%">Group Name</th>
                      <th width="60%">Subjects</th>
                      <th width="5%">Unit</th>
                      <th width="5%">Pass Mark</th>
                      <th width="10%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(subject, index) in groupSubject"
                      :key="subject.id"
                    >
                      <td>{{ index + 1 }}</td>
                      <td>{{ subject.name }}</td>
                      <td>
                        <small
                          v-for="(sub, index) in subject.subjects"
                          :key="index"
                        >
                          <b-badge variant="secondary">{{
                            sub.subject_name
                          }}</b-badge>
                          &nbsp;
                        </small>
                      </td>
                      <td>{{ subject.unit }}</td>
                      <td>{{ subject.pass_mark }}</td>
                      <td>
                        <div class="mb-2 mr-2 badge badge-pill badge-success">
                          Approved
                        </div>
                      </td>
                      <td class="text-center">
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
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('edit-group-subject');
                                  setCurrent(subject);
                                "
                              >
                                <i
                                  class="pe-7s-plus icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Edit Subject Group</span>
                              </button>
                            </div>

                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="DeleteGroup(subject)"
                              >
                                <i
                                  class="pe-7s-plus icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Delete</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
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
        :subjectData="current"
        @updated="showUpdated"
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
  data() {
    return {
      heading: "Subject Manager",
      subheading: "",
      icon: "pe-7s-study icon-gradient bg-ripe-malin",
      filters: {},
      programmes: {},
      programmeLoading: false,
      programme_subject: [],
      progid: {},
      programme_id: {},
      current: null,
      groupSubject: {},
      searchStatus: "",
      query: "",
      loading: false,
      subjectLoading: false,
      subjects: { data: {} },
      division: [],
      currentPg: null,
    };
  },
  props: {
    // data : Object
  },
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
    showUpdated() {
      this.getPaginatedSubject(this.filters, this.currentPg);
    },
    async showEdit(data) {
      this.current = null;
      await this.setCurrent(data);
      this.$bvModal.show("edit-subject");
    },
    setCurrent(subject) {
      this.current = subject;
    },
    removeRec(id) {
      this.current.splice(id, 1);
    },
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
    DeleteGroup(data) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Subject Group",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .get(
              this.route("core.structure.subjectGroup.delete", { id: data.id })
            )
            .then(() => {
              toastr["success"]("Operation Successful", "Success");
              this.getGroupSubject();
            })
            .catch((error) => {
              this.$swal("Info", "Cannot delete subject group.", "info");
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    saveSubject() {
      this.programmeLoading = true;
      let uri = this.route("core.structure.programme_subject.store");
      axios
        .post(uri, { qry: this.current, progid: this.progid })
        .then((res) => {
          this.programmeLoading = false;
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
      var status = false;
      this.current.forEach((cur) => {
        if (cur.subject_code == rec.subject_code) status = true;
      });
      if (!status) this.current.push(rec);
      else toastr["error"]("record already exist", "Error");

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
    getAllProgrammes() {
      this.loading = true;
      let uri = this.route("api.getAllProgrammes");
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
      let uri = this.route("api.getProgrammeSubject", {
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
      this.currentPg = k;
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
    this.getAllProgrammes();
    this.getDivision();
  },
};
</script>