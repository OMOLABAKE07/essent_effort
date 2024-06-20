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
          Attendance &nbsp;
          <b-badge href="#" variant="info" id="subTchManager" pill
            ><i class="fa fa-question" aria-hidden="true"></i
          ></b-badge>
          <!-- <div class="ml-auto" v-if="weekDays[4] == current_day">
            <inertia-link :href="this.route('core.structure.attendance.psychomotor-domain')"  tabindex="0"  class="btn btn-warning btn-sm text-white">
              <i class="fa spinner-grow"></i> Mark affective psychomotor
            </inertia-link>
          </div> -->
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
                        Student Attendance for {{ session_term }}
                      </div>

                      <div
                        class="btn-actions-pane-right text-capitalize actions-icon-btn d-flex pr-2"
                      >
                        <a
                          href="/core/structure/attendance/attendance_report"
                          class="btn btn-primary btn-block"
                        >
                          Attendance Report
                        </a>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-3 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Session-Term</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="ses_term_id"
                              @change="getWeeks(ses_term_id)"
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

                        <div
                          class="col-md-3 mb-3"
                          v-if="this.$page.props.auth.user.user_type_id == 1"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">LGA</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.lga"
                              @change="getSchools"
                            >
                              <option value="">-- choose one --</option>
                              <option
                                v-for="(lg, index) in localGovt"
                                :key="index"
                                :value="lg.id"
                              >
                                {{ lg.lganame }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div
                          class="col-md-3 mb-3"
                          v-if="this.$page.props.auth.user.user_type_id == 1"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Category</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.school_category"
                              @change="getSchools"
                            >
                              <option value="">-- choose one --</option>
                              <option value="public">Public</option>
                              <option value="private">Private</option>
                            </select>
                          </div>
                        </div>
                        <div
                          class="col-md-3 mb-3"
                          v-if="this.$page.props.auth.user.user_type_id == 1"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">School Type</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.school_type"
                              @change="getSchools"
                            >
                              <option value="">-- choose type --</option>
                              <option
                                v-for="(typ, index) in schoolType"
                                :key="index"
                                :value="typ.id"
                              >
                                {{ typ.type }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div
                          class="col-md-3 mb-3"
                          v-if="this.$page.props.auth.user.user_type_id == 1"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span
                                class="input-group-text"
                                v-if="getSchoolLoading == true"
                              >
                                <i class="fa fa-spinner fa-pulse fa-1x"></i>
                              </span>
                              <span class="input-group-text" v-else
                                >School</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.school_id"
                              @change="getClassDesc"
                            >
                              <option value="">-- choose School --</option>
                              <option
                                v-for="(sch, index) in schools"
                                :key="index"
                                :value="sch.id"
                              >
                                {{ sch.school_name }}
                              </option>
                            </select>
                          </div>
                        </div>

                        <div
                          class="col-md-3 mb-3"
                          v-if="config.name == 'Complex'"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Weeks</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="current_week"
                              @change="getWeekDays()"
                            >
                              <option value="">-- Select Week --</option>
                              <option
                                v-for="(wk, index) in weeks"
                                :key="index"
                                :value="wk.id"
                              >
                                {{ wk.week_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div
                          class="col-md-3 mb-3"
                          v-if="config.name == 'Complex'"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Days</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="current_day"
                              @change="
                                getDayIndex();
                                getSchoolName();
                                getRegisteredStudents(classSchId);
                              "
                            >
                              <option value="">-- Select Days --</option>
                              <option
                                v-for="(wk, index) in weekDays"
                                :key="index"
                                :value="wk"
                              >
                                {{ wk }}
                              </option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-3 mb-3">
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
                                getSchoolName();
                                getRegisteredStudents(classSchId);
                              "
                            >
                              <option value="">-- Select Class --</option>
                              <option
                                v-for="cl_sch in class_school"
                                :key="cl_sch.id"
                                :value="cl_sch.id"
                              >
                                {{ cl_sch.name }} {{ cl_sch.prog_name }}
                                {{ cl_sch.armname }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div v-show="sm_loader" class="spinner-border"></div>
                      </div>
                      <br />
                      <div
                        v-if="class_school.length < 1"
                        role="alert"
                        aria-live="polite"
                        aria-atomic="true"
                        class="alert alert-info"
                      >
                        <span class="font-weight-bold">
                          You are not allocated to any class</span
                        >
                      </div>
                      <div
                        v-if="subject_teachers"
                        class="mb-3 card card-body table-responsive"
                      >
                        <div class="row">
                          <VueElementLoading
                            :active="loading"
                            spinner="line-scale"
                            color="var(--primary)"
                          />

                          <div class="col-md-9 col-lg-9 col-12">
                            <div class="text-center my-2">
                              <label class="font-weight-bold mx-4" for="morning"
                                ><input
                                  type="radio"
                                  name="switchTime"
                                  id="morning"
                                  v-model="switchTime"
                                  value="morning"
                                />
                                Morning</label
                              >
                              <label
                                class="font-weight-bold mx-4"
                                for="afternoon"
                                ><input
                                  type="radio"
                                  name="switchTime"
                                  id="afternoon"
                                  v-model="switchTime"
                                  value="afternoon"
                                />
                                Afternoon</label
                              >
                            </div>
                            <table class="table table-hover table-bordered">
                              <thead>
                                <th>#</th>
                                <th>Student's Name</th>
                                <th
                                  v-for="(wk, index) in weekdays"
                                  :key="index"
                                  class="text-center mx-auto"
                                >
                                  {{ wk }}<br />
                                  <div
                                    v-if="
                                      students.data && index == getDayIndex()
                                    "
                                  >
                                    <div
                                      v-if="
                                        students.data &&
                                        students.data[0] &&
                                        students.data[0].attendances &&
                                        students.data[0].attendances[0]
                                          .holiday_date == current_day
                                      "
                                    >
                                      <p class="alert alert-warning p-0">
                                        Holiday set for this day
                                      </p>
                                    </div>
                                    <div v-else>
                                      <i
                                        style="cursor: pointer"
                                        class="pe-7s-check pe-2x font-weight-bold text-success"
                                        v-if="
                                          students.data &&
                                          index == getDayIndex()
                                        "
                                        @click="markAllAttendancePresent()"
                                      ></i>
                                      <i
                                        style="cursor: pointer"
                                        class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
                                        v-if="
                                          students.data &&
                                          index == getDayIndex()
                                        "
                                        @click="markAllAttendanceAbsent()"
                                      ></i>
                                      <i
                                        style="cursor: pointer"
                                        class="pe-7s-less pe-2x font-weight-bold text-secondary"
                                        v-if="
                                          students.data &&
                                          index == getDayIndex()
                                        "
                                        @click="
                                          markAllAttendanceYettobeMarked()
                                        "
                                      ></i>
                                    </div>
                                  </div>
                                </th>
                                <th>
                                  Weekly <br />
                                  Total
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
                                    reg.user.lname +
                                      " " +
                                      reg.user.fname +
                                      " " +
                                      reg.user.mname
                                  }}
                                </td>
                                <td
                                  class="text-center font-weight-bold p-0"
                                  v-for="(wk, index) in reg.attendances"
                                  :key="index"
                                >
                                  <template v-if="wk.holiday_description">
                                    <span>
                                      {{ wk.holiday_description }}
                                    </span>
                                  </template>
                                  <template v-else>
                                    <div
                                      v-if="wk.date == current_day"
                                      class="alert-success p-0"
                                    >
                                      <div
                                        :id="'spin' + wk.id + index"
                                        class="mySpin"
                                      >
                                        <span
                                          class="fa fa-spinner fa-spin fa-2x"
                                        ></span>
                                      </div>
                                      <div
                                        class=""
                                        :id="'mark' + wk.id + index"
                                      >
                                        <div
                                          v-if="
                                            formatData(wk.content)[switchTime]
                                              .is_present != NULL
                                          "
                                        >
                                          <i
                                            style="cursor: pointer"
                                            class="pe-7s-check pe-2x font-weight-bold text-success"
                                            v-if="
                                              formatData(wk.content)[switchTime]
                                                .is_present == true
                                            "
                                            @click="
                                              markAttendance(
                                                reg.id,
                                                wk.id,
                                                index
                                              )
                                            "
                                          ></i>
                                          <i
                                            style="cursor: pointer"
                                            class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
                                            v-if="
                                              formatData(wk.content)[switchTime]
                                                .is_present == false
                                            "
                                            @click="
                                              markAttendance(
                                                reg.id,
                                                wk.id,
                                                index
                                              )
                                            "
                                          ></i>
                                        </div>
                                        <div v-else>
                                          <i
                                            style="cursor: pointer"
                                            class="pe-7s-less pe-2x font-weight-bold text-secondary"
                                            @click="
                                              markAttendance(
                                                reg.id,
                                                wk.id,
                                                index
                                              )
                                            "
                                          ></i>
                                        </div>
                                      </div>
                                    </div>
                                    <div v-else>
                                      <div
                                        v-if="
                                          formatData(wk.content)[switchTime]
                                            .is_present != NULL
                                        "
                                      >
                                        <i
                                          class="pe-7s-check pe-2x font-weight-bold text-success"
                                          @click="errorClick()"
                                          v-if="
                                            formatData(wk.content)[switchTime]
                                              .is_present == 1
                                          "
                                        ></i>
                                        <i
                                          class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
                                          v-else
                                        ></i>
                                      </div>
                                      <div v-else>
                                        <i
                                          class="pe-7s-less pe-2x font-weight-bold text-secondary"
                                          @click="errorClick()"
                                        ></i>
                                      </div>
                                    </div>
                                  </template>
                                </td>
                                <td class="p-0 px-3">
                                  <span
                                    class="font-weight-bold"
                                    style="font-size: 20px"
                                  >
                                    {{ calCulateDays(reg.attendances) }}
                                  </span>
                                </td>
                              </tbody>
                            </table>
                          </div>
                          <div class="col-md-3 col-lg-3 col-12">
                            <div class="card">
                              <div class="card-header">Marking Indicators</div>
                              <div class="card-body">
                                <p style="font-size: 20px">
                                  <i
                                    class="pe-7s-check font-weight-bold text-success"
                                  ></i>
                                  Present
                                </p>
                                <p style="font-size: 20px">
                                  <i
                                    class="pe-7s-close-circle font-weight-bold text-danger"
                                  ></i>
                                  Absent
                                </p>
                                <p style="font-size: 20px">
                                  <i
                                    class="pe-7s-less font-weight-bold text-secondary"
                                  ></i>
                                  Yet to be marked
                                </p>
                              </div>
                            </div>
                          </div>
                        </div>
                        <b-row> </b-row>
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
      heading: "Manage Student Attendance",
      subheading: "Manage Attendance",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      loading: false,
      classDescId: "",
      subAllocationLoading: false,
      staffs: {},
      subject_teachers: {},
      filter: {},
      filters: {
        school_id: this.$page.props.auth.school.id,
        lga: "",
        school_type: "",
        school_category: "",
        ses_term_id: "",
      },
      class_school: {},
      classSchId: null,
      schoolname: "",
      students: {},
      prog_id: "",
      switchTime: "morning",
      ses_term_id: "",
      class_descriptions: "",
      classDescId: "",
      className: "",
      getClassesLoading: false,
      session_term: "",
      sesTermAll: "",
      st_active: Number,
      my_modal: Object,
      weekDays: {},
      dayIndex: {},
      weeks: {},
      config: {},
      current_week: "",
      current_day: "",
      weekdays: ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
      sm_loader: false,
      schoolType: {},
      schools: {},
      localGovt: {},
      getSchoolLoading: false,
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
          this.ses_term_id = this.$page.props.active_session.id;
          this.current_week = "";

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

    getSchoolName() {
      if (this.$page.props.auth.user.user_type_id == 1) {
        this.schools.filter((sch) => {
          if (sch.id == this.filters.school_id) {
            this.schoolname = sch.school_name;
          }
        });
      } else {
        this.schoolname = this.$page.props.auth.school.school_name;
      }
      this.class_school.filter((cls) => {
        if (cls.id == this.classSchId) {
          this.className = cls.name + " " + cls.armname;
        }
      });
    },

    verify(user_subject, subject_id) {
      var filterdData = user_subject.filter((ele) => {
        return ele.subject_id == subject_id;
      });
      return filterdData.length;
    },

    calCulateDays(data) {
      var count = 0;
      data.forEach((element) => {
        var dt = this.formatData(element.content)[this.switchTime];
        if (dt.is_present != null && dt.is_present == true) {
          count++;
        }
      });
      return count;
    },

    errorClick() {
      toastr.error("Day is not selected", "Success");
    },

    markAttendance(reg_id, wkId, index) {
      if ((this.ses_term_id, this.current_day)) {
        document.getElementById("mark" + wkId + index).style.display = "none";
        document.getElementById("spin" + wkId + index).style.display = "block";
        // this.loading = true;
        axios({
          method: "post",
          url: this.route("core.structure.registration.mark_attendance"),
          data: {
            session_term_week_id: this.current_week,
            reg_id: reg_id,
            day: this.current_day,
            switchTime: this.switchTime,
            sessTerm: this.session_term,
            schoolName: this.schoolname,
            className: this.className,
          },
        })
          .then((res) => {
            this.getRegisteredStudents(this.classSchId);

            toastr.success("Successful!", "Success");
          })
          .catch((err) => {
            document.getElementById("mark" + wkId + index).style.display =
              "block";
            document.getElementById("spin" + wkId + index).style.display =
              "none";
            toastr.error("Error", "Error");
          })
          .finally(() => {
            document.getElementById("mark" + wkId + index).style.display =
              "block";
            document.getElementById("spin" + wkId + index).style.display =
              "none";
            this.loading = false;
          });
      }
    },
    markAllAttendancePresent() {
      this.$swal({
        icon: "warning",
        title: "Mark All Students Present both morning and afternoon",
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
            url: this.route("core.structure.attendance.mark-students-present"),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                current_week: this.current_week,
                current_day: this.current_day,
                sessTerm: this.session_term,
                schoolName: this.schoolname,
                className: this.className,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              this.getRegisteredStudents(this.classSchId);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Marking Attendance", "error");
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
    markAllAttendanceAbsent() {
      this.$swal({
        icon: "warning",
        title: "Mark All Students Absent both morning and afternoon",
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
            url: this.route("core.structure.attendance.mark-students-absent"),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                current_week: this.current_week,
                current_day: this.current_day,
                sessTerm: this.session_term,
                schoolName: this.schoolname,
                className: this.className,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              this.getRegisteredStudents(this.classSchId);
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

    markAllAttendanceYettobeMarked() {
      this.$swal({
        icon: "warning",
        title: "Mark All Students Yet To be Marked both morning and afternoon",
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
            url: this.route("core.structure.attendance.mark-students-yet"),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                current_week: this.current_week,
                current_day: this.current_day,
                sessTerm: this.session_term,
                schoolName: this.schoolname,
                className: this.className,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              this.getRegisteredStudents(this.classSchId);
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

    formatData(data) {
      return JSON.parse(data);
    },

    getRegisteredStudents(class_id) {
      this.sm_loader = true;
      let uri = this.route(
        "core.structure.registration.registered_student_for_attendance",
        { class_id: class_id }
      );
      axios
        .post(uri, {
          filters: {
            session_term_id: this.ses_term_id,
            current_week: this.current_week,
            days: this.weekDays,
          },
        })
        .then((res) => {
          this.students = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.sm_loader = false;
        });
    },

    getWeekDays(filters = null, url = false) {
      this.students = {};
      if (this.filters) this.filters.weekId = this.current_week;
      console.log(this.filters.weekId);
      this.loading = true;
      let uri = this.route("core.structure.attendance.get-date-range");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.loading = false;
          this.weekDays = res.data;
          var date = new Date();
          this.current_day =
            date.getFullYear() +
            "-" +
            (Number(date.getMonth()) + 1) +
            "-" +
            date.getDate();
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getDayIndex() {
      return this.weekDays.indexOf(this.current_day);
    },
    getAttendanceConfig() {
      this.loading = true;
      let uri = this.route("core.structure.attendance.get-attendance-config");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.loading = false;
          this.config = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getWeeks(filters = null, url = false) {
      this.filters.ses_term_id = this.ses_term_id;
      this.loading = true;
      let uri = this.route("core.structure.attendance.get-week");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.loading = false;
          this.weeks = res.data;
          this.getWeekDays();
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getClassDesc(id) {
      this.getClassesLoading = true;
      let url = this.route("api.all_school_classes", {
        school_id: this.filters.school_id,
      });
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
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.schoolType = res.data.data;
        })
        .catch((err) => {});
    },
    getSchools() {
      this.getSchoolLoading = true;
      var url = this.route("core.structure.school.get");
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolLoading = false;
        });
    },
    fetchMoestLgas() {
      if (this.$page.props.auth.user.user_type_id == 1) {
        let url = this.route("api.get_moest_lga");
        axios.get(url).then((res) => {
          this.localGovt = res.data;
        });
      }
    },
    reloadData() {
      this.getAttendanceConfig();
      this.getActiveSessTerm();
      this.getAllTerm();
      this.getSchoolType();
      this.fetchMoestLgas();
      this.current_week = this.$page.props.active_week.id;
    },
  },
  mounted: function () {
    this.reloadData();
    if (this.$page.props.auth.user.user_type_id != 1) {
      this.getClassDesc();
    }
  },
  watch: {
    switchTime: function () {
      this.getRegisteredStudents(this.classSchId);
    },
    ses_term_id: function (newSesTermId, oldSesTermId) {
      this.filters.ses_term_id = newSesTermId;

      this.getWeeks();
    },
    weeks: function (newWeeks, oldWeeks) {
      this.current_week = "";
      this.weekDays = {};
      this.getWeekDays();
    },
  },
};
</script>
<style scoped>
.mySpin {
  display: none;
}
</style>
