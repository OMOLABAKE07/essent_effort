<template>
  <div>
    <div class="card">
      <div class="card-header-tab card-header">
        <div
          class="
            card-header-title
            font-size-lg
            text-capitalize
            font-weight-normal
          "
        >
          <i class="header-icon lnr-apartment mr-3 text-muted opacity-6"></i>
          Graphical Analysis
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <VueElementLoading
            :active="analyticsLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Session Term</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.session_term_id"
                    @change="getAnalyticsData()"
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
              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.school_type_id"
                    @change="getAnalyticsData()"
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
            </div>
          </div>
          <div class="col-md-7">
            <BarChat
              :chartdata="chartdata"
              :options="chatoptions"
              :key="chatComponentKey"
            />
          </div>
          <div class="col-md-5">
            <div class="row mb-2">
              <div class="col-md-6">
                <b>Total Schools =</b>
                {{ response_data.total_school }}
              </div>
              <div class="col-md-6">
                <b>Total Students =</b>
                {{ response_data.total_student }}
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-md-12">
                <div class="card card-body">
                  <div class="row">
                    <div class="col-md-5">
                      <span style="font-weight: 500; font-size: 14px">
                        Teachers :
                        <span
                          class="ml-3 text-right text-success"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{ parseInt(response_data.total_teacher) }}
                        </span>
                      </span>
                    </div>
                    <div class="col-md-7" style="border-left: 1px solid black">
                      <div class="row">
                        <div class="col-md-12 text-left">
                          <span style="font-weight: 500; font-size: 14px">
                            Avg per School :
                            <span
                              class="ml-3 text-right text-info"
                              style="font-weight: 500; font-size: 14px"
                            >
                              {{
                                parseInt(
                                  response_data.total_teacher /
                                    response_data.total_school
                                )
                              }}
                            </span>
                          </span>
                        </div>
                        <div class="col-md-12 text-left">
                          <span style="font-weight: 500; font-size: 14px">
                            Teacher-Student Ratio :
                            <span
                              class="ml-3 text-left text-success"
                              style="font-weight: 500; font-size: 14px"
                            >
                              1:{{
                                parseInt(
                                  response_data.total_student /
                                    response_data.total_teacher
                                )
                              }}
                            </span>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mb-2">
              <div class="col-md-12">
                <div class="card card-body">
                  <div class="row">
                    <div class="col-md-5">
                      <span style="font-weight: 500; font-size: 14px">
                        Classrooms :
                        <span
                          class="ml-3 text-right text-success"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{ response_data.total_classroom }}
                        </span>
                      </span>
                    </div>
                    <div class="col-md-7" style="border-left: 1px solid black">
                      <div class="row">
                        <div class="col-md-12 text-left">
                          <span style="font-weight: 500; font-size: 14px">
                            Avg per School :
                            <span
                              class="ml-3 text-right text-info"
                              style="font-weight: 500; font-size: 14px"
                            >
                              {{
                                parseInt(
                                  response_data.total_classroom /
                                    response_data.total_school
                                )
                              }}
                            </span>
                          </span>
                        </div>
                        <div class="col-md-12 text-left">
                          <span style="font-weight: 500; font-size: 14px">
                            Avg per Student :
                            <span
                              class="ml-3 text-left text-success"
                              style="font-weight: 500; font-size: 14px"
                            >
                              {{
                                parseInt(
                                  response_data.total_student /
                                    response_data.total_classroom
                                )
                              }}
                            </span>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mb-2">
              <div class="col-md-12">
                <div class="card card-body">
                  <div class="row">
                    <div class="col-md-5">
                      <span style="font-weight: 500; font-size: 14px">
                        Funiture (Desk) :
                        <span
                          class="ml-3 text-right text-success"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{ response_data.total_desk }}
                        </span>
                      </span>
                    </div>
                    <div class="col-md-7" style="border-left: 1px solid black">
                      <div class="row">
                        <div class="col-md-12 text-left">
                          <span style="font-weight: 500; font-size: 14px">
                            Avg per School :
                            <span
                              class="ml-3 text-right text-info"
                              style="font-weight: 500; font-size: 14px"
                            >
                              {{
                                parseInt(
                                  response_data.total_desk /
                                    response_data.total_school
                                )
                              }}
                            </span>
                          </span>
                        </div>
                        <div class="col-md-12 text-left">
                          <span style="font-weight: 500; font-size: 14px">
                            Avg per Student :
                            <span
                              class="ml-3 text-left text-success"
                              style="font-weight: 500; font-size: 14px"
                            >
                              {{
                                parseInt(
                                  response_data.total_desk /
                                    response_data.total_student
                                )
                              }}
                            </span>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mb-2">
              <div class="col-md-12">
                <div class="card card-body">
                  <div class="row">
                    <div class="col-md-5">
                      <span style="font-weight: 500; font-size: 14px">
                        Funiture (Chair) :
                        <span
                          class="ml-3 text-right text-success"
                          style="font-weight: 500; font-size: 12px"
                        >
                          {{ response_data.total_chair }}
                        </span>
                      </span>
                    </div>
                    <div class="col-md-7" style="border-left: 1px solid black">
                      <div class="row">
                        <div class="col-md-12 text-left">
                          <span style="font-weight: 500; font-size: 14px">
                            Avg per School :
                            <span
                              class="ml-3 text-right text-info"
                              style="font-weight: 500; font-size: 14px"
                            >
                              {{
                                parseInt(
                                  response_data.total_chair /
                                    response_data.total_school
                                )
                              }}
                            </span>
                          </span>
                        </div>
                        <div class="col-md-12 text-left">
                          <span style="font-weight: 500; font-size: 14px">
                            Avg per Student :
                            <span
                              class="ml-3 text-left text-success"
                              style="font-weight: 500; font-size: 14px"
                            >
                              {{
                                parseInt(
                                  response_data.total_chair /
                                    response_data.total_student
                                )
                              }}
                            </span>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-12 mt-5">
            <div class="table-responsive-sm">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th rowspan="2">#</th>
                    <th rowspan="2">LGA Name</th>
                    <th rowspan="2">Student</th>
                    <th rowspan="2">Teacher</th>
                    <th rowspan="2">Teacher-Studet Ratio</th>
                    <th rowspan="2">Classrooms</th>
                    <th rowspan="2">Classroom Student Ratio</th>
                    <th colspan="2">Desk</th>
                    <th colspan="2">Chair</th>
                  </tr>
                  <tr>
                    <!-- <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th> -->
                    <th>Available</th>
                    <th>Required</th>
                    <th>Available</th>
                    <th>Required</th>
                  </tr>
                </thead>

                <tbody>
                  <tr v-for="(lga, index) in response_data.label" :key="index">
                    <td>
                      {{ index + 1 }}
                    </td>
                    <td>
                      {{ lga }}
                    </td>
                    <td>
                      <a
                        href="javascript:;"
                        @click="
                          setCurrent(lga);
                          $bvModal.show('student_analysis');
                        "
                        >{{ response_data.student_count[index] || "-" }}</a
                      >
                    </td>
                    <td>
                      <a
                        href="javascript:;"
                        @click="
                          setCurrent(lga);
                          $bvModal.show('teacher_analysis');
                        "
                        >{{ response_data.teacher_count[index] || "-" }}</a
                      >
                    </td>
                    <td>
                      <a
                        href="javascript:;"
                        @click="
                          setCurrent(response_data.lga_id[index]);
                          $bvModal.show('teacher_student_ratio_in_school');
                        "
                        >1 :
                        {{
                          parseInt(
                            response_data.student_count[index] /
                              response_data.teacher_count[index]
                          ) || "-"
                        }}</a
                      >
                    </td>
                    <td>
                      <a
                        href="javascript:;"
                        @click="
                          setCurrent(response_data.lga_id[index]);
                          $bvModal.show('classroom_in_school');
                        "
                      >
                        {{ response_data.classroom_count[index] || "-" }}
                      </a>
                    </td>

                    <td>
                      <a
                        href="javascript:;"
                        @click="
                          setCurrent(response_data.lga_id[index]);
                          $bvModal.show('student_class_ratio_in_school');
                        "
                      >
                        1 :
                        {{
                          parseInt(
                            response_data.student_count[index] /
                              response_data.classroom_count[index]
                          ) || "-"
                        }}
                      </a>
                    </td>
                    <template>
                      <td class="table-success">
                        <a
                          href="javascript:;"
                          @click="
                            setCurrent(response_data.lga_id[index]);
                            $bvModal.show('furnitures_in_school');
                          "
                        >
                          {{ response_data.desk_count[index] || "-" }}
                        </a>
                      </td>
                      <td class="table-danger">
                        <a
                          href="javascript:;"
                          @click="
                            setCurrent(response_data.lga_id[index]);
                            $bvModal.show('furnitures_in_school');
                          "
                        >
                          {{
                            response_data.student_count[index] -
                              response_data.desk_count[index] || "-"
                          }}</a
                        >
                      </td>
                    </template>
                    <template>
                      <td class="table-success">
                        <a
                          href="javascript:;"
                          @click="
                            setCurrent(response_data.lga_id[index]);
                            $bvModal.show('furnitures_in_school');
                          "
                        >
                          {{ response_data.chair_count[index] || "-" }}
                        </a>
                      </td>
                      <td class="table-danger">
                        <a
                          href="javascript:;"
                          @click="
                            setCurrent(response_data.lga_id[index]);
                            $bvModal.show('furnitures_in_school');
                          "
                        >
                          {{
                            response_data.student_count[index] -
                              response_data.chair_count[index] || "-"
                          }}
                        </a>
                      </td>
                    </template>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <b-modal
      id="student_analysis"
      size="lg"
      hide-footer
      :title="'School Student in ' + current.lga_name"
    >
      <StudentPerLga :parameters="current" />
    </b-modal>

    <b-modal
      id="teacher_analysis"
      size="lg"
      hide-footer
      :title="'School Teachers in ' + current.lga_name"
    >
      <TeacherPerLga :parameters="current" />
    </b-modal>

    <b-modal
      id="teacher_student_ratio_in_school"
      size="lg"
      hide-footer
      :title="'Teacher Student Ratio'"
    >
      <TeacherStudentRatio :parameters="current" />
    </b-modal>

    <b-modal
      id="student_class_ratio_in_school"
      size="lg"
      hide-footer
      :title="'Class Student Ratio'"
    >
      <ClassStudentRatio :parameters="current" />
    </b-modal>

    <b-modal
      id="classroom_in_school"
      size="lg"
      hide-footer
      :title="'Classrooms In School'"
    >
      <ClassroomInSchool :parameters="current" />
    </b-modal>

    <b-modal
      id="furnitures_in_school"
      size="lg"
      hide-footer
      :title="'Furniture In School'"
    >
      <FurnitureInSchool :parameters="current" />
    </b-modal>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import BarChat from "@/Pages/Charts/chart.js";
import { library } from "@fortawesome/fontawesome-svg-core";
import StudentPerLga from "./Partials/StudentPerLga";
import TeacherPerLga from "./Partials/TeacherPerLga";
import TeacherStudentRatio from "./Partials/TeacherStudentRatio";
import ClassStudentRatio from "./Partials/ClassStudentRatio";
import ClassroomInSchool from "./Partials/ClassroomInSchool";
import FurnitureInSchool from "./Partials/FurnitureInSchool";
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
    VueElementLoading,
    BarChat,
    StudentPerLga,
    TeacherPerLga,
    TeacherStudentRatio,
    ClassStudentRatio,
    ClassroomInSchool,
    FurnitureInSchool,
  },

  data: () => ({
    current: {},
    analyticsLoading: false,
    loading: false,
    localGovt: {},
    filters: {},
    school_type: {},
    session_term: {},
    chatComponentKey: 0,
    response_data: {},
    chatoptions: {
      layout: {
        padding: {
          left: 0,
          right: 8,
          top: 0,
          bottom: 0,
        },
      },
      scales: {
        yAxes: [
          {
            ticks: {
              display: true,
              beginAtZero: true,
            },
            gridLines: {
              display: true,
            },
          },
        ],
        xAxes: [
          {
            ticks: {
              display: true,
            },
            gridLines: {
              display: true,
            },
          },
        ],
      },
      legend: {
        display: true,
      },
      responsive: true,
      maintainAspectRatio: false,
    },
    chartdata: {
      labels: [],
      datasets: [
        {
          label: "Student",
          backgroundColor: "RGBA(37,0,191,0.32)",
          borderColor: "RGBA(37,0,191,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [],
        },
        {
          label: "Desk",
          backgroundColor: "rgba(11, 235, 67, 0.91)",
          borderColor: "RGBA(37,0,191,1)",
          borderWidth: 1,
          hoverBackgroundColor: "RGBA(225,0,0,0.23)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [],
        },
        {
          label: "Chair",
          backgroundColor: "rgba(141, 11, 235, 0.91)",
          borderColor: "RGBA(37,0,191,1)",
          borderWidth: 1,
          hoverBackgroundColor: "rgba(235, 11, 216, 0.91)",
          hoverBorderColor: "RGBA(0,255,0,0.99)",
          borderCapStyle: "round",
          data: [],
        },
      ],
    },
    analytics_data: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.filters.lga_id = cur;
      this.filters.lga_name = cur;
      this.current = this.filters;
    },
    getAnalyticsData() {
      this.analyticsLoading = true;
      this.loading = true;
      axios
        .post(
          this.route(
            "core.structure.school.infrastructure.admin.analytics_data"
          ),
          {
            filters: this.filters,
          }
        )
        .then((res) => {
          this.response_data = res.data.data;
          this.analytics_data = {
            total_schools: res.data.data.total_school,
            total_students: res.data.data.total_reg_student,
            total_teachers: res.data.data.total_teacher,
            total_classroom: res.data.data.total_classroom,
            total_desk: res.data.data.total_desk,
            total_chair: res.data.data.total_chair,
          };

          this.chartdata.labels = res.data.data.label;
          this.chartdata.datasets[0].data = res.data.data.student_count;
          this.chartdata.datasets[1].data = res.data.data.desk_count;
          this.chartdata.datasets[2].data = res.data.data.chair_count;
        })
        .catch((err) => {
          // console.log(err);
        })
        .finally(() => {
          this.chatComponentKey += 1;
          this.analyticsLoading = false;
        });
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
    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        res.data.data.forEach((element) => {
          if (element.status == "active")
            this.filters.session_term_id = element.id;
        });
      });
    },
  },
  mounted() {
    this.getSessionTerm();
    this.getSchoolType();
    this.getAnalyticsData();
  },
};
</script>
