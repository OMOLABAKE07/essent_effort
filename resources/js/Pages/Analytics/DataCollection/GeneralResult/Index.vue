<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div>
        <div class="row mb-3">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <div class="row pr-2 pl-2">
                  <div class="col-md-3 space_up">
                    <div class="input-group pb-4">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Session Term</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.session_term_id"
                      >
                        <option value="">--select--</option>
                        <option
                          v-for="item in sessionTerms"
                          :key="item.id"
                          :value="item.id"
                        >
                          {{ item.session_name }} {{ item.term_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="input-group pb-4">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Programme</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.programme_id"
                      >
                        <option value="">--Select Programme--</option>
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
                  <div class="col-md-4">
                    <div class="input-group pb-4">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School Category</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.sch_category_id"
                      >
                        <option value="">--Select Category--</option>
                        <option value="public">Public</option>
                        <option value="aprivate">A.Private</option>
                        <option value="uprivate">U.Private</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <button class="btn btn-success px-5" @click="fetchSectionA">
                      Fetch
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <div class="card-header mb-3">
                  <h5 class="card-title">Performance Analysis Distribution</h5>
                </div>
                <div
                  class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0"
                >
                  <VueElementLoading
                    :active="chartLoading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <BarChat
                    v-if="!loading"
                    :chartdata="chartdata"
                    :options="chatoptions"
                    :key="chatComponentKey"
                  />
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <VueElementLoading
                  :active="performanceTableLoading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead>
                      <tr class="text-center">
                        <th
                          width="15%"
                          rowspan="2"
                          style="padding-top: 45px !important"
                          scope="col"
                        >
                          Class
                        </th>
                        <td colspan="3">Pass Rate %</td>
                        <td colspan="3">Fail Rate %</td>
                        <td rowspan="2">Highest Weighted Avg.</td>
                        <td rowspan="2">Lowest Weighted Avg.</td>
                      </tr>
                      <tr>
                        <td>Male</td>
                        <td>Female</td>
                        <td>Total</td>
                        <td>Male</td>
                        <td>Female</td>
                        <td>Total</td>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(dt, i) in performanceTableData" :key="i">
                        <td>{{ dt.name }}</td>
                        <td>
                          <span
                            v-if="dt.TOTAL_MALE_PASS"
                            class="text-info"
                            style="cursor: pointer"
                            @click="setFilters('pass', 'male', dt)"
                          >
                            {{ dt.TOTAL_MALE_PASS }}
                          </span>
                          <span v-else>-</span>
                        </td>
                        <td>
                          <span
                            v-if="dt.TOTAL_FEMALE_PASS"
                            class="text-info"
                            style="cursor: pointer"
                            @click="setFilters('pass', 'female', dt)"
                          >
                            {{ dt.TOTAL_FEMALE_PASS }}
                          </span>
                          <span v-else>-</span>
                        </td>
                        <td>
                          <span
                            v-if="dt.TOTAL_PASS"
                            class="text-info"
                            style="cursor: pointer"
                            @click="setFilters('pass', 'total', dt)"
                          >
                            {{ dt.TOTAL_PASS }}
                          </span>
                          <span v-else>-</span>
                        </td>
                        <td>
                          <span
                            v-if="dt.TOTAL_MALE_FAIL"
                            class="text-info"
                            style="cursor: pointer"
                            @click="setFilters('fail', 'male', dt)"
                          >
                            {{ dt.TOTAL_MALE_FAIL }}
                          </span>
                          <span v-else>-</span>
                        </td>
                        <td>
                          <span
                            v-if="dt.TOTAL_FEMALE_FAIL"
                            class="text-info"
                            style="cursor: pointer"
                            @click="setFilters('fail', 'female', dt)"
                          >
                            {{ dt.TOTAL_FEMALE_FAIL }}
                          </span>
                          <span v-else>-</span>
                        </td>
                        <td>
                          <span
                            v-if="dt.TOTAL_FAIL"
                            class="text-info"
                            style="cursor: pointer"
                            @click="setFilters('fail', 'total', dt)"
                          >
                            {{ dt.TOTAL_FAIL }}
                          </span>
                          <span v-else>-</span>
                        </td>
                        <td>
                          <span
                            v-if="dt.HIGHEST_AVG"
                            class="text-info"
                            style="cursor: pointer"
                          >
                            {{ dt.HIGHEST_AVG }}
                          </span>
                          <span v-else>-</span>
                        </td>
                        <td>
                          <span
                            v-if="dt.LOWEST_AVG"
                            class="text-info"
                            style="cursor: pointer"
                          >
                            {{ dt.LOWEST_AVG }}
                          </span>
                          <span v-else>-</span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="row pr-2 pl-2">
                  <div class="col-md-5 space_up">
                    <div class="input-group pb-4">
                      <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading">
                          <i class="fa fa-spinner fa-spin fa-1x"></i>
                        </span>
                        <span class="input-group-text" v-else>Class</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.class_id"
                      >
                        <option
                          :value="cl.classes_id ? cl.classes_id : cl.id"
                          v-for="cl in classes"
                          :key="cl.id"
                        >
                          {{ cl.class_name ? cl.class_name : cl.name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-5">
                    <div class="input-group pb-4">
                      <div class="input-group-prepend">
                        <span class="input-group-text" v-if="tradeSubjLoading">
                          <i class="fa fa-spinner fa-spin fa-1x"></i>
                        </span>
                        <span class="input-group-text" v-else
                          >Trade Subjects</span
                        >
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.trade_subject_id"
                      >
                        <option value="">-- Select --</option>
                        <option
                          v-for="trade in tradeSubjects"
                          :key="trade.id"
                          :value="trade.id"
                        >
                          {{ trade.subject_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <button class="btn btn-success px-5" @click="fetchSectionB">
                      Fetch
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-12">
            <div class="card mb-5">
              <div class="card-body">
                <VueElementLoading
                  :active="performancePerLgaLoading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive">
                  <table
                    class="table table-bordered"
                    style="font-size: 12px; min-width: 1500px !important"
                  >
                    <tbody>
                      <tr>
                        <th rowspan="2" style="padding-top: 45px !important">
                          Local Government
                        </th>
                        <td
                          v-for="subj in subjects"
                          :key="subj.id"
                          colspan="3"
                          class="text-center"
                        >
                          <span>{{ subj.subject_name }}</span>
                        </td>
                        <td
                          v-if="tableTradeSubj"
                          colspan="3"
                          class="text-center"
                        >
                          {{ tableTradeSubj.subject_name }}
                        </td>
                      </tr>
                      <tr>
                        <template v-for="subj in subjects">
                          <td width="30%" class="text-center no-wrap">
                            Total Reg. <br />Students
                          </td>
                          <td width="30%" class="text-center">Pass</td>
                          <td width="30%" class="text-center">Fail</td>
                        </template>
                        <template v-if="tableTradeSubj">
                          <td width="30%" class="text-center no-wrap">
                            Total Reg. <br />Students
                          </td>
                          <td width="30%" class="text-center">Pass</td>
                          <td width="30%" class="text-center">Fail</td>
                        </template>
                      </tr>
                      <tr
                        v-for="lga_data in performanceLgaData"
                        :key="lga_data.id"
                        :title="lga_data.lg_name"
                      >
                        <td class="no-wrap">{{ lga_data.lg_name }}</td>
                        <template v-for="(sbj, i) in lga_data.subj_details">
                          <td class="text-center text-primary">
                            <span v-if="sbj.details.TOTAL_REG">
                              <span class="no-wrap">
                                {{ sbj.details.TOTAL_REG }}
                              </span>
                              <!-- <div class=" action_div text-capitalize actions-icon-btn">
                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                        <span slot="button-content">
                                          <span class="pointer no-wrap">
                                            {{sbj.details.TOTAL_REG}}
                                          </span>
                                        </span>
                                        <div>
                                          <button 
                                            type="button" 
                                            tabindex="0"
                                            class=" dropdown-item" 
                                            @click="setTableFilters(lga_data, i, 'total')"
                                          >
                                            <span> View Breakdown</span>
                                          </button>
                                        </div>
                                    </b-dropdown>
                                  </div> -->
                            </span>
                            <span v-else>-</span>
                          </td>
                          <td class="text-center text-info">
                            <span v-if="sbj.details.PASS_COUNT">
                              <div
                                class="action_div text-capitalize actions-icon-btn"
                              >
                                <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                >
                                  <span slot="button-content">
                                    <span class="pointer no-wrap">
                                      {{ sbj.details.PASS_COUNT }}
                                      <span class="text-success">
                                        ({{
                                          calculatePercentage(
                                            sbj.details.PASS_COUNT,
                                            sbj.details.TOTAL_REG
                                          )
                                        }}%)
                                      </span>
                                    </span>
                                  </span>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        setTableFilters(lga_data, i, 'pass')
                                      "
                                    >
                                      <span> View Breakdown</span>
                                    </button>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="setBestTenFilters(lga_data, i)"
                                    >
                                      <span> Best 10</span>
                                    </button>
                                    <!-- <button
                                            type="button"
                                            tabindex="1"
                                            class=" dropdown-item" 
                                          >
                                            <span> Download as excel  </span>
                                          </button> -->
                                  </div>
                                </b-dropdown>
                              </div>
                            </span>
                            <span v-else>-</span>
                          </td>
                          <td class="text-center text-info">
                            <span v-if="sbj.details.FAIL_COUNT">
                              <div
                                class="action_div text-capitalize actions-icon-btn"
                              >
                                <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                >
                                  <span slot="button-content">
                                    <span class="pointer no-wrap">
                                      {{ sbj.details.FAIL_COUNT }}
                                      <span class="text-danger">
                                        ({{
                                          calculatePercentage(
                                            sbj.details.FAIL_COUNT,
                                            sbj.details.TOTAL_REG
                                          )
                                        }}%)
                                      </span>
                                    </span>
                                  </span>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        setTableFilters(lga_data, i, 'fail')
                                      "
                                    >
                                      <span> View Breakdown</span>
                                    </button>
                                    <!-- <button
                                            type="button"
                                            tabindex="1"
                                            class=" dropdown-item" 
                                          >
                                            <span> Download as excel  </span>
                                          </button> -->
                                  </div>
                                </b-dropdown>
                              </div>
                            </span>
                            <span v-else>-</span>
                          </td>
                        </template>
                        <template v-if="tableTradeSubj">
                          <td class="text-center text-primary">
                            <span v-if="tableTradeSubj.details.TOTAL_REG">
                              <div
                                class="action_div text-capitalize actions-icon-btn"
                              >
                                <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                >
                                  <span slot="button-content">
                                    <span class="pointer">
                                      {{ tableTradeSubj.details.TOTAL_REG }}
                                    </span>
                                  </span>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        setTableFilters(
                                          lga_data,
                                          tableTradeSubj,
                                          'total',
                                          'trade'
                                        )
                                      "
                                    >
                                      <span> View Breakdown</span>
                                    </button>
                                    <!-- <button
                                            type="button"
                                            tabindex="1"
                                            class=" dropdown-item" 
                                          >
                                            <span> Download as excel  </span>
                                          </button> -->
                                  </div>
                                </b-dropdown>
                              </div>
                            </span>
                            <span v-else>-</span>
                          </td>
                          <td class="text-center text-info">
                            <span v-if="tableTradeSubj.details.PASS_COUNT">
                              <div
                                class="action_div text-capitalize actions-icon-btn"
                              >
                                <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                >
                                  <span slot="button-content">
                                    <span class="pointer no-wrap">
                                      {{ tableTradeSubj.details.PASS_COUNT }}
                                      <span class="text-success">
                                        ({{
                                          calculatePercentage(
                                            tableTradeSubj.details.PASS_COUNT,
                                            tableTradeSubj.details.TOTAL_REG
                                          )
                                        }}%)
                                      </span>
                                    </span>
                                  </span>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        setTableFilters(
                                          lga_data,
                                          tableTradeSubj,
                                          'pass',
                                          'trade'
                                        )
                                      "
                                    >
                                      <span> View Breakdown</span>
                                    </button>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        setBestTenFilters(lga_data, i, 'trade')
                                      "
                                    >
                                      <span> Best 10</span>
                                    </button>
                                    <!-- <button
                                            type="button"
                                            tabindex="1"
                                            class=" dropdown-item" 
                                          >
                                            <span> Download as excel  </span>
                                          </button> -->
                                  </div>
                                </b-dropdown>
                              </div>
                            </span>
                            <span v-else>-</span>
                          </td>
                          <td class="text-center text-info">
                            <span v-if="tableTradeSubj.details.FAIL_COUNT">
                              <div
                                class="action_div text-capitalize actions-icon-btn"
                              >
                                <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                >
                                  <span slot="button-content">
                                    <span class="pointer no-wrap">
                                      {{ tableTradeSubj.details.FAIL_COUNT
                                      }}<span class="text-danger">
                                        ({{
                                          calculatePercentage(
                                            tableTradeSubj.details.FAIL_COUNT,
                                            tableTradeSubj.details.TOTAL_REG
                                          )
                                        }}%)
                                      </span>
                                    </span>
                                  </span>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        setTableFilters(
                                          lga_data,
                                          tableTradeSubj,
                                          'fail',
                                          'trade'
                                        )
                                      "
                                    >
                                      <span> View Breakdown</span>
                                    </button>
                                    <!-- <button
                                            type="button"
                                            tabindex="1"
                                            class=" dropdown-item" 
                                          >
                                            <span> Download as excel  </span>
                                          </button> -->
                                  </div>
                                </b-dropdown>
                              </div>
                            </span>
                            <span v-else>-</span>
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
      </div>

      <!-- Breakdown per lga for performance per class -->
      <b-modal id="res-per-lga" size="lg" hide-footer>
        <template v-slot:modal-title>
          <b class="text-capitalize">{{ filters.className }}</b> Result
          <b class="text-capitalize">{{ filters.gender }} {{ filters.type }}</b>
          Rate Breakdown per LGA
        </template>
        <LGABreakdown :my_modal="this.$bvModal" :filters="filters" />
      </b-modal>

      <!-- Breakdown per school for performance per LGA -->
      <b-modal id="res-per-sch" size="lg" hide-footer>
        <template v-slot:modal-title>
          <b class="text-capitalize"
            >{{ filters.classsName }} {{ filters.subjectName }}</b
          >
          Result <b class="text-capitalize">{{ filters.type }}</b> Rate
          Breakdown per school for
          <b class="text-capitalize">{{ filters.lgaName }}</b> LGA
        </template>
        <performance-lga-school-breakdown
          :my_modal="this.$bvModal"
          :filters="filters"
        />
      </b-modal>

      <!-- Best 10 per LGA -->
      <b-modal id="best-ten" size="xl" hide-footer>
        <template v-slot:modal-title>
          <b class="text-capitalize">BEST 10 {{ filters.classsName }}</b>
          students in <b>{{ filters.subjectName }}</b> for
          <b class="text-capitalize">{{ filters.lgaName }}</b> LGA
        </template>
        <best-ten :my_modal="this.$bvModal" :filters="filters" />
      </b-modal>
    </div>
  </transition>
</template>
  
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import BarChat from "../../../Charts/chart";
import VueElementLoading from "vue-element-loading";
import LGABreakdown from "./Partials/LGABreakdown.vue";
import PerformanceLGASchoolBreakdown from "./Partials/PerformanceLGASchoolBreakdown.vue";
import BestTen from "./Partials/BestTen.vue";

export default {
  props: ["user_data"],
  components: {
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    BarChat,
    VueElementLoading,
    LGABreakdown,
    "performance-lga-school-breakdown": PerformanceLGASchoolBreakdown,
    "best-ten": BestTen,
  },
  data() {
    return {
      heading: "Result Analysis",
      subheading: ".",
      icon: "pe-7s-map icon-gradient bg-tempting-azure",
      sessionTerms: { data: [] },
      programmes: {},
      classes: {},
      performanceTableData: {},
      performanceLgaData: {},
      tradeSubjects: {},
      subjects: {},
      tableTradeSubj: {},
      chartLoading: false,
      performanceTableLoading: false,
      performancePerLgaLoading: false,
      getClassesLoading: false,
      tradeSubjLoading: false,
      filters: {
        session_term_id: "",
        programme_id: "",
        class_id: "",
        trade_subject_id: "",
        sch_category_id: "public",
      },
      loading: false,
      chartdata: {
        labels: [],
        datasets: [
          {
            label: "Pass(%)",
            backgroundColor: "RGBA(0,254,0,0.32)",
            borderColor: "RGBA(0,254,0,1)",
            borderWidth: 1,
            hoverBackgroundColor: "RGBA(0,254,0,0.7)",
            hoverBorderColor: "RGBA(0,254,0,0.99)",
            borderCapStyle: "round",
            data: [],
          },
          {
            label: "Fail(%)",
            backgroundColor: "RGBA(244,67,54,0.32)",
            borderColor: "RGBA(244,67,54,1)",
            borderWidth: 1,
            hoverBackgroundColor: "RGBA(244,67,54,0.7)",
            hoverBorderColor: "RGBA(244,67,54,0.99)",
            borderCapStyle: "round",
            data: [],
          },
        ],
      },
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
        maintainAspectRatio: true,
      },
      chatComponentKey: 0,
    };
  },

  methods: {
    getAllSessionTerm() {
      this.loading = true;
      let uri = route("api.get_session_term");
      axios
        .get(uri)
        .then((res) => {
          this.sessionTerms = res.data.data;
          // let sessTerm = res.data.data.find((el) => el.status == "active");
          this.filters.session_term_id = this.$page.props.active_session.id;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getAllProgrammes() {
      this.loading = true;
      let uri = route("api.getAllProgrammes");
      axios
        .get(uri)
        .then((res) => {
          this.programmes = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    async fetchResultChartData() {
      this.chartLoading = true;
      await axios
        .post(route("datacollection.admin.result.chartdata"), this.filters)
        .then((res) => {
          this.chartdata.labels = res.data.data.LGA;
          this.chartdata.datasets[0].data = res.data.data.PASS;
          this.chartdata.datasets[1].data = res.data.data.FAIL;
        })
        .catch((err) => {
          console.log(err.response.message);
        })
        .finally(() => {
          this.chartLoading = false;
          this.chatComponentKey += 1;
        });
    },
    async fetchResultTableData() {
      this.performanceTableLoading = true;
      await axios
        .post(
          route("datacollection.admin.result.performance_table"),
          this.filters
        )
        .then((res) => {
          this.performanceTableData = res.data.data;
        })
        .catch((err) => {
          console.log(err.response.message);
        })
        .finally(() => {
          this.performanceTableLoading = false;
        });
    },
    getClasses() {
      this.getClassesLoading = true;
      this.classes = {};
      let url = this.filters.programme_id
        ? "/api/classes/" + this.filters.programme_id
        : "/result/admin/uploads/classesonly/fetch";
      axios
        .get(url)
        .then((res) => {
          this.classes = res.data.data ? res.data.data : res.data;
          this.filters.class_id = this.classes[0].id;
          this.getClassesLoading = false;
        })
        .catch((err) => {
          this.getClassesLoading = false;
        });
    },
    getTradeSubjects() {
      this.tradeSubjLoading = true;
      axios
        .get("/api/trade_subjects/" + this.filters.class_id)
        .then((res) => {
          this.tradeSubjects = res.data;
          // this.filters.class_id = this.classes[0].id
        })
        .catch((err) => {
          console.log(err.response.message);
        })
        .finally(() => (this.tradeSubjLoading = false));
    },
    async fetchPerformancePerLga() {
      this.performancePerLgaLoading = true;
      await axios
        .post(
          route("datacollection.admin.result.performance_per_lga"),
          this.filters
        )
        .then((res) => {
          this.performanceLgaData = res.data;
          this.subjects = this.performanceLgaData[0].subjects;
          this.tableTradeSubj = this.performanceLgaData[0].trade_subjects;
        })
        .catch((err) => {
          console.log(err.response.message);
        })
        .finally(() => {
          this.performancePerLgaLoading = false;
        });
    },
    fetchSectionA() {
      this.fetchResultChartData();
      this.fetchResultTableData();
      this.fetchPerformancePerLga();
    },
    fetchSectionB() {
      this.fetchPerformancePerLga();
    },
    calculatePercentage(num, den) {
      return Math.round((num / den) * 100);
    },
    setClassName(id) {
      this.classes.forEach((cls) => {
        if (cls.classes_id && cls.classes_id == id) {
          this.filters.classsName = cls.class_name ? cls.class_name : cls.name;
        }
      });
    },
    setFilters(type, gender, data) {
      this.filters.type = type;
      this.filters.gender = gender;
      this.filters.class_data_id = data.id;
      this.filters.className = data.name;
      this.$bvModal.show("res-per-lga");
    },
    setBestTenFilters(lga, index, indicator) {
      this.filters.lgaName = lga.lg_name;
      this.filters.subjectName = indicator
        ? indicator.subject_name
        : lga.subjects[index].subject_name;
      this.filters.lga_id = lga.lga_id;
      this.filters.subject_id = indicator
        ? indicator.id
        : lga.subjects[index].id;
      this.$bvModal.show("best-ten");
    },
    setTableFilters(lga, index, type, indicator) {
      this.filters.type = type;
      this.filters.lgaName = lga.lg_name;
      this.filters.subjectName = indicator
        ? indicator.subject_name
        : lga.subjects[index].subject_name;
      this.filters.lga_id = lga.lga_id;
      this.filters.subject_id = indicator
        ? indicator.id
        : lga.subjects[index].id;
      this.$bvModal.show("res-per-sch");
    },
  },
  mounted() {
    this.getAllSessionTerm();
    this.getAllProgrammes();
    this.getClasses();
    this.fetchResultChartData();
    this.fetchResultTableData();
    this.fetchPerformancePerLga();
  },
  watch: {
    "filters.session_term_id": function () {
      // this.fetchResultChartData();
      // this.fetchResultTableData();
    },
    "filters.programme_id": function () {
      // this.fetchResultChartData();
      // this.fetchResultTableData();
      this.getClasses();
    },
    "filters.class_id": function () {
      this.getTradeSubjects();
      this.setClassName(this.filters.class_id);
      // this.fetchPerformancePerLga()
    },
    "filters.sch_category_id": function () {
      // this.fetchResultChartData();
      // this.fetchResultTableData();
      // this.fetchPerformancePerLga()
    },
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
  
<style>
table th,
.table td {
  vertical-align: middle !important;
}
.text-info {
  color: #023cc1 !important;
}
.text-primary {
  color: #0a160b !important;
}
.pointer:hover {
  color: rgb(75, 108, 26);
  cursor: pointer;
  text-decoration: underline;
}
.action_div .dropdown-toggle::after {
  display: none !important;
}
</style>
  