<template>
  <div>
    <page-title
      class="mt-1"
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>

    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Attendance Report For
          <span
            v-if="selectedTerm && selectedClass && selectedProg"
            class="ml-1 font-weight-bold"
          >
            {{ selectedTerm[0].session_name }}
            {{ selectedTerm[0].term_name }}
            {{ selectedProg[0].name }} -
            {{ selectedClass[0].name }}
          </span>
        </div>

        <div
          v-if="attendance_report.length != ''"
          class="btn-actions-pane-right text-capitalize actions-icon-btn d-flex pr-2"
        >
          <!-- href="/core/structure/attendance/attendance_report_download" -->

          <a
            class="btn btn-alternate btn-block"
            @click="get_attendance_report_download"
          >
            Download Attendance Report
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="row mb-3">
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
                  v-for="(typ, index) in school_type"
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
                <span class="input-group-text" v-if="getSchoolLoading == true"
                  ><i class="fa fa-spinner fa-pulse fa-1x"></i
                ></span>
                <span class="input-group-text" v-else>School</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.school_id"
                @change="getSchoolProgrammes"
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

          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session Term</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.sessTermId"
              >
                <option value="">--select--</option>
                <option
                  v-for="item in session_term"
                  :key="item.id"
                  :value="item.id"
                >
                  {{ item.session_name }} {{ item.term_name }}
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
                v-model="filters.programme_id"
                @change="getClasses(filters.programme_id)"
              >
                <option value="">--Select Programme--</option>
                <option
                  v-for="program in school_programmes"
                  :key="program.id"
                  :value="program.id"
                >
                  {{ program.name }}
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
                v-model="filters.classId"
                @change="getData()"
              >
                <option value="">-- Select Class --</option>
                <option
                  v-for="(cls, index) in classes"
                  :key="index"
                  :value="cls.id"
                >
                  {{ cls.name }}
                </option>
              </select>
            </div>
          </div>

          <div
            class="col-md-3"
            v-if="selectedTerm && selectedClass && selectedProg"
          >
            <button
              class="btn btn-alternate btn-block"
              @click="get_attendance_report"
            >
              Fetch Report
            </button>
          </div>
        </div>

        <div class="row">
          <div class="col-md-3">
            <div class="mb-3 widget-chart text-left card">
              <div class="widget-content p-0 w-100">
                <div class="widget-content-outer">
                  <div class="widget-content-left mb-4">
                    <div class="text-dark text-center fsize-1">
                      <b>Colors</b>
                    </div>
                  </div>
                  <div class="widget-content-left fsize-1">
                    <span style="font-size: 15px">
                      <i
                        class="mdi mdi-square font-weight-bold text-success"
                      ></i>
                      Morning
                    </span>
                    &nbsp;&nbsp;
                    <span style="font-size: 15px">
                      <i class="mdi mdi-square font-weight-bold text-dark"></i>
                      Afternoon
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="mb-3 widget-chart text-left card">
              <div class="widget-content p-0 w-100">
                <div class="widget-content-outer">
                  <div class="widget-content-left mb-3">
                    <div class="text-dark text-center fsize-1">
                      <b>Marking Indicators</b>
                    </div>
                  </div>
                  <div class="widget-content-left fsize-1">
                    <span style="font-size: 15px">
                      <i
                        class="mdi mdi-check font-weight-bold text-success"
                      ></i>
                      Present
                    </span>
                    &nbsp;&nbsp;
                    <span style="font-size: 15px">
                      <i class="mdi mdi-close font-weight-bold text-dark"></i>
                      Absent
                    </span>
                    &nbsp;&nbsp;
                    <div style="font-size: 15px">
                      <i
                        class="mdi mdi-minus font-weight-bold text-success"
                      ></i>
                      Yet to be marked
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-12">
            <div class="card widget-chart text-left px-0">
              <div class="card-body">
                <div class="d-flex">
                  <span
                    >No. of time <br />
                    school opened</span
                  >
                  <span class="ml-auto text-right"
                    ><h1 class="text-success font-weight-bold">
                      {{
                        this.attendance_report.opened
                          ? Number(this.attendance_report.opened)
                          : "-"
                      }}
                    </h1></span
                  >
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="widget-chart text-left card">
              <div class="widget-content p-0 w-100">
                <div class="widget-content-outer">
                  <div class="widget-content-left">
                    <div class="text-dark text-center fsize-1">
                      <b>Marking Progress</b>
                    </div>
                  </div>
                  <span class="text-dark">
                    Total Expected Markings: {{ totalExpectedMarking }}
                  </span>
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left pr-2 fsize-1">
                      <div class="widget-numbers mt-0 fsize-1 text-alternate">
                        {{ totalMarkedPercentage }}%
                      </div>
                    </div>
                    <div class="widget-content-right w-100">
                      <div class="progress-bar-xs progress">
                        <div
                          class="progress-bar bg-alternate"
                          role="progressbar"
                          :aria-valuenow="totalMarkedPercentage + '%'"
                          aria-valuemin="0"
                          aria-valuemax="100"
                          :style="{ width: totalMarkedPercentage + '%' }"
                        ></div>
                      </div>
                    </div>
                  </div>
                  <div class="widget-content-left fsize-1">
                    <div class="text-dark">
                      Completed Markings:

                      {{ totalMarkedAttendance }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <br />
        <div
          class="alert alert-warning text-center"
          v-if="
            !filters.sessTermId || !filters.programme_id || !filters.classId
          "
        >
          <!-- v-if="!filters.sessTermId || !filters.progId || !filters.classDescId" -->
          <i class="fas fa-info-circle"></i>
          <b>Select all filters to fetch Attendance Report</b>
        </div>
        <div
          class="scroll-area-lg"
          style="overflow-x: scroll !important; height: 400px"
        >
          <!-- v-else -->

          <div class="">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div
              class="mb-3 card card-body shadow-none table-wrapper table-responsive-lg"
              v-if="attendance_report.length != ''"
            >
              <table
                class="table table-responsive-sm table-sm scheme-table table-striped table-bordered table-hover"
                style="width: 2000px !important"
              >
                <thead>
                  <tr>
                    <!-- <th width="5%" rowspan="2">#</th> -->
                    <th width="1%" rowspan="2" class="fixed-column">Student</th>
                    <th width="1%" rowspan="2">Gender</th>
                    <th
                      width="1%"
                      colspan="5"
                      class="text-center"
                      v-for="(wk, index) in attendance_report.weeks"
                      :key="index"
                    >
                      {{ wk.week_name }}
                    </th>
                    <th width="3%" rowspan="2">Total</th>
                    <th width="3%" rowspan="2">Percentage</th>
                  </tr>
                  <tr>
                    <th
                      v-for="(wk, index) in days"
                      :key="index + '_' + wk"
                      class="text-center"
                    >
                      {{ wk }}
                    </th>
                  </tr>
                </thead>

                <tbody
                  v-for="(wk, index) in extractedContentsPerStudent"
                  :key="index"
                >
                  <td width="3%" class="fixed-column">
                    {{
                      wk.student.lname +
                      " " +
                      wk.student.fname +
                      " " +
                      wk.student.mname
                    }}
                  </td>
                  <td width="3%">
                    {{ wk.student.sex }}
                  </td>
                  <td
                    width="5%"
                    v-for="(wk, index) in extractedContentsPerStudent[index]
                      .contents"
                    :key="index"
                  >
                    <tr
                      class="d-flex justify-content-center align-items-center"
                    >
                      <td>
                        <p
                          style="font-size: 15px"
                          class="text-center"
                          v-if="wk.morning.is_present == true"
                        >
                          <i class="mdi mdi-check text-success"></i>
                        </p>
                        <p
                          style="font-size: 15px"
                          class="text-center"
                          v-else-if="wk.morning.is_present == false"
                        >
                          <i
                            class="mdi mdi-times font-weight-bold text-success"
                          ></i>
                        </p>

                        <p style="font-size: 15px" v-else>
                          <i class="mdi mdi-minus text-success"></i>
                        </p>
                      </td>
                      <td>
                        <p
                          style="font-size: 15px"
                          class="text-center"
                          v-if="wk.afternoon.is_present == true"
                        >
                          <i class="mdi mdi-check text-dark"></i>
                        </p>
                        <p
                          style="font-size: 15px"
                          class="text-center"
                          v-else-if="wk.afternoon.is_present == false"
                        >
                          <i class="fa fa-times text-dark"></i>
                        </p>

                        <p style="font-size: 15px" v-else>
                          <i class="mdi mdi-minus text-dark"></i>
                        </p>
                      </td>
                    </tr>
                  </td>
                  <td>
                    <tr>
                      <td
                        v-if="wk.length != ''"
                        class="font-weight-bold text-center"
                        style="font-size: 15px"
                      >
                        {{ wk.totalContent }}
                      </td>
                      <td
                        v-else
                        class="font-weight-bold text-center"
                        style="font-size: 15px"
                      >
                        -
                      </td>
                    </tr>
                  </td>
                  <td>
                    <tr>
                      <td
                        v-if="wk.length != ''"
                        class="font-weight-bold text-center"
                        style="font-size: 15px"
                      >
                        {{ wk.percentageAttendance }} %
                      </td>
                      <td
                        v-else
                        class="font-weight-bold text-center"
                        style="font-size: 15px"
                      >
                        -
                      </td>
                    </tr>
                  </td>

                  <!-- <div v-if="wk.length !=''">
                    <td   class="font-weight-bold text-center" style="font-size: 15px">
                      
                    </td>
                  </div>
                   
                  <div v-else>
                     <td  class="font-weight-bold text-center " style="font-size: 15px">
                      
                    </td>
                  </div> -->
                </tbody>
              </table>
            </div>
            <!-- <div class="alert alert-info text-center" v-else>
              No Record Found
            </div> -->
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import Spinner from "vue-spinkit";
// import { inertia } from "@inertiajs/inertia-vue";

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
  computed: {
    attendance_report_data() {
      return {
        attendance_report_filter: this.filters,
      };
    },
  },
  components: {
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Spinner,
    // inertia,
  },
  metaInfo() {
    return {
      title: "Attendance Report",
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Attendance Report",
      subheading: "Manage Attendance Report",
      icon: "vsm-icon pe-7s-menu",
      schemeLoading: false,
      school_programmes: {},
      getClassesLoading: false,
      getSubjectLoading: false,
      sesTermAll: "",
      class_descriptions: {},
      loading: false,
      filters: {
        classId: "",
        term_id: "",
        subjectId: "",
        programme_id: "",
        sessTermId: "",
        school_id: "",
        lga: "",
        school_type: "",
        school_category: "",
      },
      schoolId: this.$page.props.auth.school.id,
      attendance_report: [],
      session_term: {},
      days: [],
      contentValues: [],
      extractedContentsPerStudent: {},
      selectedTerm: "",
      selectedClass: "",
      selectedProg: "",
      DaysSchoolOpened: "",
      totalExpectedMarking: "",
      totalMarkedPercentage: "",
      totalMarkedAttendance: "",
      localGovt: "",
      schoolType: "",
      schools: "",
      getSchoolLoading: false,
      school_type: {},
      classes: {},
    };
  },
  methods: {
    // Get all Term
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

    getSchoolProgrammes() {
      if (this.$page.props.auth.user.user_type_id == 3) {
        this.filters.school_id = this.schoolId;
      }
      let url = this.route("api.school_programme", {
        school_id: this.filters.school_id,
      });
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
      });
    },

    getClasses(id) {
      this.filters.classId = "";
      this.getClassesLoading = true;
      axios
        .get("/api/classes/" + id)
        .then((res) => {
          this.classes = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    get_attendance_report() {
      this.getAttendanceReport(this.filters);
    },

    get_attendance_report_download() {
      const objectAsString = JSON.stringify(this.filters);

      this.$inertia.visit(
        "/core/structure/attendance/attendance_report_download?filter=" +
          encodeURIComponent(objectAsString)
        // {
        //   method: "get",
        //   data: { attendance_filter: this.filters },
        // }
      );
    },
    getAttendanceReport(filters = null, url = false) {
      this.loading = true;

      this.getData();
      let uri = this.route("core.structure.attendance.get_attendance_report");
      axios
        .post(uri, {
          filters: this.filters,
          current_week: this.current_week,
          school_id: this.school_id,
        })
        .then((res) => {
          this.loading = false;
          this.attendance_report = res.data;

          this.fetchDays();
          this.getContents(this.attendance_report.students);
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    fetchDays() {
      // Assuming the response contains an array of weeks with days
      const weeks = this.attendance_report.weeks;

      // Extract the days from the first week
      const days = weeks.length > 0 ? weeks[0].days : [];

      // Shorten the days to their abbreviated form
      const abbreviatedDays = days.map((day) => {
        switch (day) {
          case "Sunday":
            return "Sun";
          case "Monday":
            return "M";
          case "Tuesday":
            return "T";
          case "Wednesday":
            return "W";
          case "Thursday":
            return "Th";
          case "Friday":
            return "F";

          default:
            return day;
        }
      });

      // Duplicate the abbreviated days for each week
      const replicatedDays = [];

      weeks.forEach(() => {
        replicatedDays.push(...abbreviatedDays);
      });

      // Update the days array with the replicated abbreviated days
      this.days = replicatedDays;
    },

    getContents() {
      // Assuming you already have the data object from the API response.
      // For example, you can set the data object in the created() hook.
      const studentsData = this.attendance_report.students;
      const totalDays = this.attendance_report.weeks.reduce(
        (total, week) => total + week.days.length,
        0
      );

      this.DaysSchoolOpened = totalDays;

      // Multiply totalDays by the number of students
      const totalDaysTimesStudents = totalDays * studentsData.length;
      this.totalExpectedMarking = totalDaysTimesStudents * 2;

      // Initialize an array to store the extracted contents for all students
      this.extractedContentsPerStudent = [];

      // Variable to store the total marked attendance for all students
      let totalMarkedAttendanceAllStudents = 0;

      // Loop through each student's data
      studentsData.forEach((student) => {
        // Check if the student has attendance data
        if (student.attendance && Array.isArray(student.attendance)) {
          // Extract the contents array for the current student
          const studentContents = student.attendance.flatMap(
            (item) => item.content || [] // Provide an empty array as default if 'content' is undefined
          );

          // Calculate the total of attendance content and the number of days with attendance for the current student
          let totalContent = 0;
          let daysWithAttendance = 0;
          studentContents.forEach((content) => {
            const morningPresent = content.morning.is_present;
            const afternoonPresent = content.afternoon.is_present;

            // Update the calculation for totalContent
            if (morningPresent && afternoonPresent) {
              totalContent += 2; // Both morning and afternoon are marked, so add 2 for the day
              daysWithAttendance += 1;
            } else if (morningPresent || afternoonPresent) {
              totalContent += 1; // Either morning or afternoon is marked, so add 1 for the day
              daysWithAttendance += 1;
            }
          });

          // Calculate the overall percentage of marked days and round it off to the nearest whole number

          // Calculate the percentage of attendance for the current student
          const percentageAttendance = (daysWithAttendance / totalDays) * 100;

          // Round up the percentageAttendance to 2 decimal places
          const roundedPercentageAttendance = parseFloat(
            percentageAttendance.toFixed(1)
          );

          // Push an object representing the student and their extracted contents to the array
          this.extractedContentsPerStudent.push({
            student: student,
            contents: studentContents,
            totalContent: totalContent,
            percentageAttendance: roundedPercentageAttendance,
          });

          // Add the totalContent of the current student to the total marked attendance for all students
          totalMarkedAttendanceAllStudents += totalContent;
        }
      });

      const overallPercentage = Math.round(
        (totalMarkedAttendanceAllStudents / (totalDaysTimesStudents * 2)) * 100
      );

      this.totalMarkedPercentage = overallPercentage;

      this.totalMarkedAttendance = totalMarkedAttendanceAllStudents;
    },

    getData() {
      this.selectedTerm = this.sesTermAll.filter(
        (e) => e.id == this.filters.sessTermId
      );
      this.selectedClass = this.classes.filter(
        (e) => e.id == this.filters.classId
      );
      this.selectedProg = this.school_programmes.filter(
        (e) => e.id == this.filters.programme_id
      );
    },

    fetchMoestLgas() {
      if (this.$page.props.auth.user.user_type_id == 1) {
        let url = this.route("api.get_moest_lga");
        axios.get(url).then((res) => {
          this.localGovt = res.data;
        });
      }
    },

    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },

    getSchools() {
      this.getSchoolLoading = true;
      this.filters.school_id = "";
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

    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        let sessTerm = res.data.data.find((el) => el.status == "active");
        this.activeTerm = sessTerm;
        this.filters.session_term_id = sessTerm.id;
      });
    },

    checkDropdownsFilled() {
      if (
        this.selectedTerm !== "" &&
        this.selectedProg !== "" &&
        this.selectedClass !== ""
      ) {
        this.allDropdownsFilled = true;
      } else {
        this.allDropdownsFilled = false;
      }
    },

    reloadData() {
      this.getAllTerm();
      this.getSchoolProgrammes();
      this.fetchMoestLgas();

      this.getSessionTerm();
    },
  },

  selectedTerm: "checkDropdownsFilled",
  selectedProg: "checkDropdownsFilled",
  selectedClass: "checkDropdownsFilled",

  mounted: function () {
    this.reloadData();
    this.getSchoolType();
    if (this.$page.props.auth.user.user_type_id != 1) {
      this.getClassDesc();
    }
    this.filters.sessTermId = this.$page.props.active_session.id;
    this.current_week = this.$page.props.active_week.id;
    this.checkDropdownsFilled();

    this.school_id = this.$page.props.auth.school.id;
  },
};
</script>

<style>
@media screen and (max-width: 768px) {
  .scheme-table {
    width: 1000px !important;
  }
}
.subtopic-list {
  list-style-type: none;
  margin: 0;
  padding: 0;
}
.grid-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
  grid-gap: 10px;
}
/* .table-wrapper table {
  table-layout: fixed;
} */
.fixed-column {
  position: sticky;
  left: 0;
  z-index: 1;
  background-color: #ffffff;
}
</style>
