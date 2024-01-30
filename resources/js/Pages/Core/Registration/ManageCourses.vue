<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Subject Registration &nbsp;
          <b-badge href="#" variant="info" id="subTchManager" pill
            ><i class="fa fa-question" aria-hidden="true"></i
          ></b-badge>
        </div>
        <b-popover
          :target="'subTchManager'"
          :placement="'right'"
          title="Allocate Subject Registration"
          triggers="hover focus"
          :content="'Kindly register students respective subject  e.g click on the icons to register course.'"
        >
        </b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <b-row>
                <b-col lg="12">
                  <div
                    v-if="session_term == ''"
                    role="alert"
                    aria-live="polite"
                    aria-atomic="true"
                    class="alert alert-danger"
                  >
                    No active session-term set yet. Please, go back to the
                    appropriate menu and set an active session-term for your
                    school.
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
                        <i
                          class="header-icon lnr-list icon-gradient bg-amy-crisp"
                        ></i>
                        Student subject registration for {{ session_term }}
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
                              v-model="ses_term_id"
                              @change="
                                getAllStaffs();
                                getRegisteredStudents(classSchId, ses_term_id);
                                getSelectedTerm(ses_term_id);
                              "
                            >
                              <option value="">-- Select Term --</option>
                              <option
                                v-for="ses_term in sesTermAll"
                                :key="ses_term.id"
                                :value="ses_term.id"
                              >
                                {{
                                  ses_term.session_name +
                                  " - " +
                                  ses_term.term_name
                                }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Programme</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="prog_id"
                              @change="
                                getClassDesc(prog_id);
                                getSubjects(prog_id);
                              "
                            >
                              <option value="">-- Select Programme --</option>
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
                        <div class="col-md-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span
                                class="input-group-text"
                                v-if="getClassesLoading == true"
                                ><i class="fa fa-spinner fa-pulse fa-1x"></i
                              ></span>
                              <span class="input-group-text" v-else
                                >Available Classes</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="classSchId"
                              @change="
                                getRegisteredStudents(classSchId, ses_term_id)
                              "
                            >
                              <option value="">-- Select Class --</option>
                              <option
                                v-for="cl_sch in class_school"
                                :key="cl_sch.id"
                                :value="cl_sch.id"
                              >
                                {{ cl_sch.name }}{{ cl_sch.armname }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-4" v-if="classSchId">
                          <button
                            type="button"
                            tabindex="0"
                            class="btn btn-primary btn-block"
                            @click="registerAllSubject(filters)"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-grow-early mr-2"
                            ></i>
                            <span> Registered Subjects for All Students</span>
                          </button>
                        </div>
                        <div class="col-md-4" v-if="classSchId">
                          <button
                            type="button"
                            tabindex="0"
                            class="btn btn-danger btn-block"
                            @click="removeUnregistered"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-grow-early mr-2"
                            ></i>
                            <span> Clear Unregistered Subjects</span>
                          </button>
                        </div>
                      </div>
                      <br />

                      <div
                        v-if="subject_teachers"
                        class="mb-3 card card-body table-responsive"
                      >
                        <table class="table table-hover table-bordered">
                          <thead>
                            <th>#</th>
                            <th>Student's Name</th>
                            <th
                              v-for="subject in subject_teachers"
                              :key="subject.id"
                              :title="subject.subject_name"
                              style="cursor: pointer; text-align: center"
                            >
                              {{ subject.subject_code }} <br />
                              <i
                                class="pe-7s-check pe-2x font-weight-bold text-success"
                                v-if="classSchId"
                                @click="regPerticularSubject(subject)"
                              ></i>
                              <i
                                class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
                                v-if="classSchId"
                                @click="deRegPerticularSubject(subject)"
                              ></i>
                            </th>
                          </thead>
                          <tbody
                            v-for="(reg, index) in students.data"
                            :key="reg.id"
                          >
                            <td>{{ index + 1 }}</td>
                            <td>
                              {{
                                reg.user &&
                                reg.user.fname +
                                  " " +
                                  reg.user.mname +
                                  " " +
                                  reg.user.lname
                              }}
                            </td>
                            <td
                              class="text-center font-weight-bold"
                              v-for="subject in subject_teachers"
                              :key="subject.id"
                            >
                              <div
                                :id="'spin' + subject.id + index"
                                class="mySpin"
                              >
                                <span
                                  class="fa fa-spinner fa-spin fa-2x"
                                ></span>
                              </div>
                              <div :id="'mark' + subject.id + index">
                                <i
                                  style="cursor: pointer"
                                  class="pe-7s-check pe-2x font-weight-bold text-success"
                                  v-if="verify(reg.subjects, subject.id)"
                                  @click="
                                    addOrRemoveCourse(
                                      reg.user_id,
                                      reg.session_term_id,
                                      subject.id,
                                      reg.id,
                                      index
                                    )
                                  "
                                ></i>
                                <i
                                  style="cursor: pointer"
                                  class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
                                  v-else
                                  @click="
                                    addOrRemoveCourse(
                                      reg.user_id,
                                      reg.session_term_id,
                                      subject.id,
                                      reg.id,
                                      index
                                    )
                                  "
                                ></i>
                              </div>
                            </td>
                          </tbody>
                        </table>
                        <b-row>
                          <!-- <b-col  v-if="!userHasPermission('setup.allocation.subject_teacher.create')" lg="12">
                                            <button type="button" tabindex="0" class="btn btn-primary btn-sm float-right" @click="saveSelections">
                                                <span> Save All</span>
                                            </button>
                                        </b-col> -->
                        </b-row>
                      </div>
                    </div>
                    <!-- <div class="d-block text-right card-footer">
                                <pagination :links="subject_teachers.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                            </div> -->
                  </div>
                </b-col>
              </b-row>
            </div>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Manage Student Subject",
      subheading: "Manage Student  Subjects",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      loading: false,
      classDescId: "",
      subAllocationLoading: false,
      staffs: {},
      subject_teachers: {},
      filter: {},
      class_school: {},
      classSchId: null,
      programmes: {},
      students: {},
      prog_id: "",
      ses_term_id: "",
      class_descriptions: "",
      classDescId: "",
      className: "",
      getClassesLoading: false,
      session_term: "",
      sesTermAll: "",
      st_active: Number,
      my_modal: Object,
    };
  },

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    getActiveSessTerm() {
      let url = this.route("api.get_active_term");
      axios
        .get(url)
        .then((res) => {
          this.st_active = res.data.data.id;
          this.ses_term_id = res.data.data.id;

          this.session_term =
            res.data.data.session.session_name +
            " - " +
            res.data.data.term.term_name;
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
    getSelectedTerm(id) {
      var ses = this.sesTermAll.filter((ses) => {
        return ses.id == id;
      });
      this.session_term =
        ses[0].session.session_name + " - " + ses[0].term.term_name;
    },
    saveSelections() {},
    verify(user_subject, subject_id) {
      var filterdData = user_subject.filter((ele) => {
        return ele.subject_id == subject_id;
      });
      return filterdData.length;
    },
    //add or remove registration
    addOrRemoveCourse(user_id, session_term_id, subj_id, reg_id, index) {
      document.getElementById("spin" + subj_id + index).style.display = "block";
      document.getElementById("mark" + subj_id + index).style.display = "none";
      if (this.ses_term_id && this.prog_id) {
        this.loading = true;
        axios({
          method: "post",
          url: this.route(
            "core.structure.registration.student_subject.register_subject"
          ),
          data: {
            sessTermId: session_term_id,
            user_id: user_id,
            subj_id: subj_id,
            reg_id: reg_id,
          },
        })
          .then((res) => {
            this.getRegisteredStudents(this.classSchId, this.ses_term_id);
            document.getElementById("mark" + subj_id + index).style.display =
              "block";
            document.getElementById("spin" + subj_id + index).style.display =
              "none";
            toastr.success("Registration Successful", "Success");
          })
          .catch((err) => {
            document.getElementById("mark" + subj_id + index).style.display =
              "block";
            document.getElementById("spin" + subj_id + index).style.display =
              "none";
            toastr.error("Error", "Error");
          })
          .finally(() => {
            document.getElementById("mark" + subj_id + index).style.display =
              "block";
            document.getElementById("spin" + subj_id + index).style.display =
              "none";
            this.loading = false;
          });
      }
    },

    getAnalytics() {
      axios({
        method: "post",
        url: this.$route("academics.register-course"),
        data: {
          sessTermId: session_term_id,
          user_id: user_id,
          subj_id: subj_id,
          reg_id: reg_id,
        },
      })
        .then((res) => {
          this.registeredCourses();
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          toastr["error"]("cannot delete this course registration", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getRegisteredStudents(class_id, ses_term_id) {
      if (class_id) {
        this.loading = true;
        let uri = this.route(
          "core.structure.registration.registered_student_for_course",
          { class_id: class_id, session_term_id: ses_term_id }
        );
        axios
          .get(uri)
          .then((res) => {
            this.loading = false;
            this.students = res.data.data;
          })
          .catch((err) => {
            this.loading = false;
          })
          .finally(() => {
            this.loading = false;
          });
      }
    },
    getClassDesc(id) {
      this.getClassesLoading = true;
      let url = this.route("api.school_classes", { programme_id: id });
      axios
        .get(url)
        .then((res) => {
          this.class_school = res.data.data;
          this.getClassesLoading = false;
        })
        .catch((err) => {
          this.getClassesLoading = false;
        });
    },

    getAllStaffs(filters = null, url = false) {
      this.subAllocationLoading = true;
      let uri = url
        ? url
        : this.route("core.users.teachers.school_teacher", {
            school_id: this.$page.props.auth.school.id,
            session_term_id: this.ses_term_id,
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
    getAllProgrammes() {
      this.subAllocationLoading = true;
      axios
        .get(
          this.route("api.school_programme", {
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          this.programmes = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "error", "error");
        })
        .finally(() => {
          this.subAllocationLoading = false;
        });
    },
    registerAllSubject(filters = null, url = false) {
      this.$swal({
        icon: "warning",
        title: "Register all Subjects",
        text: "Are you sure you want to Perform this operation ?",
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
          axios({
            method: "post",
            url: this.route(
              "core.structure.registration.register_all_subjects_for_student"
            ),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                programme_id: this.prog_id,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              this.getRegisteredStudents(this.classSchId, this.ses_term_id);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Registering Subjects for Students", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    regPerticularSubject(subject) {
      this.$swal({
        icon: "warning",
        title: "Register " + subject.subject_name + " for all student",
        text: "Are you sure you want to Perform this operation ?",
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
          axios({
            method: "post",
            url: this.route(
              "core.structure.registration.register_subject_for_all_student"
            ),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                programme_id: this.prog_id,
                subject_id: subject.id,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              this.getRegisteredStudents(this.classSchId, this.ses_term_id);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Registering Subjects for Students", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    deRegPerticularSubject(subject) {
      this.$swal({
        icon: "warning",
        title: "Remove " + subject.subject_name + " for all student",
        text: "Are you sure you want to Perform this operation ?",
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
          axios({
            method: "post",
            url: this.route(
              "core.structure.registration.de_register_subject_for_all_student"
            ),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                programme_id: this.prog_id,
                subject_id: subject.id,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              this.getRegisteredStudents(this.classSchId, this.ses_term_id);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Registering Subjects for Students", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    getSubjects(programme_id) {
      this.subAllocationLoading = true;
      axios({
        method: "get",
        url: this.route(
          "core.structure.registration.subject_teacher.get_subjects",
          {
            programme_id: programme_id,
            school_id: this.$page.props.auth.school.id,
          }
        ),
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
    },
    reloadData() {
      this.getAllStaffs();
      this.getAllProgrammes();
      this.getActiveSessTerm();
      this.getAllTerm();
    },
    removeUnregistered() {
      this.$swal({
        icon: "warning",
        title: "Clear Unregistered Subjects ",
        text: "Are you sure you want perform this operation?",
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
              this.route(
                "core.structure.registration.remove_unregistered_subjects"
              ),
              {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                programme_id: this.prog_id,
                schoolId: this.$page.props.auth.school.id,
              }
            )
            .then(() => {
              toastr.success("Operation Successful", "success");
            })
            .catch((err) => {
              this.$swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
  },
  mounted: function () {
    this.reloadData();
  },
};
</script>
<style scoped>
.mySpin {
  display: none;
}
</style>
