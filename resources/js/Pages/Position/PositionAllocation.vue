<template>
  <!-- <div v-if="userHasPermission('setup.allocation.subject_teacher.create')"> -->
  <b-row>
    <b-col lg="12">
      <div
        v-if="session_term == ''"
        role="alert"
        aria-live="polite"
        aria-atomic="true"
        class="alert alert-danger"
      >
        No active session-term set yet. Please, go back to the appropriate menu
        and set an active session-term for your school.
      </div>
      <div class="main-card mb-3 mt-3 card" v-else>
        <VueElementLoading
          :active="subAllocationLoading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-header">
          <div
            class="card-header-title font-size-lg text-capitalize font-weight-normal"
          >
            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
            School Head Allocation for {{ session_term }}
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session-Term</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.ses_term_id"
                  @change="
                    getAllStaffs();
                    getTeacherAndPosition(filter);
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
          </div>
          <br />
          <div
            v-if="prog_id !== '' && classDescId !== ''"
            role="alert"
            aria-live="polite"
            aria-atomic="true"
            class="alert alert-info"
          >
            Select from the list of subjects below and allocate teacher to the
            subject
          </div>
          <div v-if="subject_teachers" class="mb-3 card card-body">
            <table class="table table-hover">
              <thead>
                <th>#</th>
                <th>Position Name</th>
                <th>Teachers Name</th>
                <th class="text-center">Display Name</th>
                <th></th>
              </thead>
              <tbody v-for="(subject, index) in subject_teachers" :key="index">
                <td>{{ index + 1 }}</td>
                <td>{{ subject.position_name }}</td>

                <td>
                  <select
                    class="form-control custom-select"
                    v-model="subject.user_id"
                  >
                    <option value="">--Choose Teacher--</option>
                    <option
                      v-for="staff in staffs"
                      :key="staff.user_id"
                      :value="staff.user_id"
                    >
                      {{
                        staff.lname +
                        " - " +
                        staff.fname +
                        " - " +
                        staff.mname +
                        "-" +
                        "(" +
                        staff.userid +
                        ")"
                      }}
                    </option>
                  </select>
                </td>
                <td class="text-center">
                  <span
                    class="badge badge-pill"
                    :class="
                      school_type_id === 1 ? 'badge-primary' : 'badge-secondary'
                    "
                  >
                    {{ school_type_id === 1 ? "Head Teacher" : "Principal" }}
                  </span>

                  <!-- <input
                    type="text"
                    name=""
                    class="form-control"
                    id=""
                    required
                    v-model="subject.display_name"
                    placeholder="Enter Principal or Head of School"
                  /> -->
                </td>
                <td class="text-center" v-if="subject.user_id != null">
                  <button
                    class="btn btn-dark"
                    @click="removeAllocation(subject)"
                  >
                    Remove Allocation
                  </button>
                </td>
              </tbody>
            </table>
            <b-row>
              <b-col v-if="!userHasPermission('position.allocation')" lg="12">
                <button
                  type="button"
                  tabindex="0"
                  class="btn btn-primary btn-sm float-right"
                  @click="saveSelections"
                >
                  <span> Save All</span>
                </button>
              </b-col>
            </b-row>
          </div>
        </div>
        <!-- <div class="d-block text-right card-footer">
                        <pagination :links="subject_teachers.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                    </div> -->
      </div>
    </b-col>
  </b-row>
  <!-- </div> -->
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";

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
  props: {
    my_modal: Object,
  },
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  mounted: function () {
    this.reloadData();
    // console.log(this.$page.props, 9999);
    this.school_type_id = this.$page?.props?.auth.school.school_type_id;
  },
  data() {
    return {
      classDescId: "",
      subAllocationLoading: false,
      staffs: {},
      subject_teachers: {},
      filter: {},
      class_school: {},
      classSchId: null,
      programmes: {},
      subj_teachers: {},
      filter: {},
      subject: {},
      display_name: [],
      prog_id: "",
      ses_term_id: "",
      class_descriptions: "",
      classDescId: "",
      className: "",
      getClassesLoading: false,
      session_term: "",
      sesTermAll: "",
      st_active: Number,
      form: {
        teacher: [],
      },
      subschid: this.$cookies.get("current_sub_school"),
      school_type_id: 1, //default primary
    };
  },

  methods: {
    getActiveSessTerm() {
      let url = this.route("api.get_active_term");
      axios
        .get(url)
        .then((res) => {
          this.st_active = res.data.data.id;
          this.session_term =
            res.data.data.session.session_name +
            " - " +
            res.data.data.term.term_name;
          this.filter.ses_term_id = res.data.data.id;
          this.getTeacherAndPosition(this.filter);
        })
        .catch((err) => {
          this.$this.$swal(
            "Error",
            "Unable to fetch active session-term",
            "error"
          );
        });
    },
    getAllTerm() {
      this.loading = true;
      axios
        .get(this.route("api.get_session_term"))
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getTeacherAndPosition(filters = null, url = false) {
      if (this.$page.props.auth.school.id) {
        this.subAllocationLoading = true;
        axios({
          method: "post",
          data: this.filter,
          url: this.route("position.getTeacherAndPosition", {
            school_id: this.$page.props.auth.school.id,
          }),
        })
          .then((res) => {
            this.subject_teachers = res.data;
          })
          .catch((err) => {
            this.$swal("Error", "error", "error");
          })
          .finally(() => {
            this.subAllocationLoading = false;
          });
      }
    },

    getAllStaffs(filters = null, url = false) {
      this.subAllocationLoading = true;
      let uri = url
        ? url
        : this.route("core.users.teachers.school_teacher", {
            school_id: this.$page.props.auth.school.id,
            session_term_id: this.filter.ses_term_id,
          });
      axios
        .get(uri, { filters: filters })
        .then((res) => {
          this.staffs = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "error", "error");
        })
        .finally(() => {
          this.subAllocationLoading = false;
        });
    },

    saveSelections() {
      // this.subAllocationLoading = true;
      axios({
        method: "post",
        url: this.route("position.saveTeacherAndPosition", {
          school_id: this.$page.props.auth.school.id,
        }),
        data: {
          filter: this.filter,
          data: this.subject_teachers,
          display_name:
            this.school_type_id === 1 ? "Head Teacher" : "Principal",
        },
      })
        .then(({ data }) => {
          this.subAllocationLoading = false;
          toastr["success"]("success", "Success");
          this.getTeacherAndPosition();
        })
        .catch((err) => {
          this.$swal("Error", "error", "error");
          this.subAllocationLoading = false;
        });
    },

    removeAllocation(rec) {
      this.subAllocationLoading = true;
      this.$swal({
        icon: "warning",
        title: "Remove Allocated Teacher for " + rec.position_name,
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
          axios
            .post(
              this.route("position.removeTeacher", {
                school_id: this.$page.props.auth.school.id,
              }),
              {
                session_term_id: this.filter.ses_term_id,
                data: rec,
              }
            )
            .then(({ data }) => {
              this.subAllocationLoading = false;
              toastr["success"]("operation Successful", "success");
              this.getTeacherAndPosition();
            })
            .catch((err) => {
              this.subAllocationLoading = false;
              this.$this.$swal("Error", "Operation Failed", "error");
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.subAllocationLoading = false;
        }
      });
    },
    reloadData() {
      this.getActiveSessTerm();
      this.getAllStaffs();
      this.getAllTerm();
    },

    closeMe() {
      //   this.$page.errors = {};
      this.my_modal.hide("Create-Institution");
    },
  },
  watch: {
    "filter.ses_term_id": function () {
      this.getTeacherAndPosition(this.filter);
    },
  },
};
</script>
