<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div>
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="row">
          <div class="col" v-for="(ana, ind) in report_analytics" :key="ind">
            <div class="card-shadow-danger mb-3 widget-chart text-left card">
              <div class="widget-content p-0 w-100">
                <div class="widget-content-outer">
                  <div class="widget-content-left">
                    <div class="text-dark text-center fsize-1">
                      <b>{{ ana.type }}</b>
                    </div>
                  </div>
                  <span class="text-dark mb-3"
                    >Class Arm with registered students:
                    {{ ana.TOTAL_SYNC }}</span
                  >
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left pr-2 fsize-1">
                      <div class="widget-numbers mt-0 fsize-1 text-alternate">
                        {{
                          calculatePacentage(ana.TOTAL_ARMS, ana.TOTAL_SYNC) +
                          "%"
                        }}
                      </div>
                    </div>
                    <div class="widget-content-right w-100">
                      <div class="progress-bar-xs progress">
                        <div
                          class="progress-bar bg-alternate"
                          role="progressbar"
                          :aria-valuenow="
                            calculatePacentage(ana.TOTAL_ARMS, ana.TOTAL_SYNC) +
                            '%'
                          "
                          aria-valuemin="0"
                          aria-valuemax="100"
                          :style="
                            'width:' +
                            calculatePacentage(ana.TOTAL_ARMS, ana.TOTAL_SYNC) +
                            '%'
                          "
                        ></div>
                      </div>
                    </div>
                  </div>
                  <div class="widget-content-left fsize-1">
                    <div class="text-dark text-center">
                      <b>{{ ana.TOTAL_ARMS }} Class Arms </b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <VueElementLoading
            :active="downloadLoading"
            text="Downloading Excel..."
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="col-sm-12">
            <div class="mb-3 card">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                  </i>
                  Student Registration Analysis
                </div>

                <div class="btn-actions-pane-right text-capitalize">
                  <button
                    v-show="filters.lga"
                    class="btn btn-primary"
                    @click="downloadExcel"
                  >
                    Export to Excel
                  </button>
                  <button
                    type="submit"
                    class="btn btn-alternate mr-3"
                    @click="$bvModal.show('lga-analysis')"
                  >
                    <i class="pe-7s-graph mr-2"></i>
                    Registration per LGA
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Session Term</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.session_term"
                        @change="get_sync_report_data(filters)"
                      >
                        <option value="">-- choose type --</option>
                        <option
                          v-for="ses_term in sesTermAll"
                          :key="ses_term.id"
                          :value="ses_term.id"
                        >
                          {{
                            ses_term.session_name + " - " + ses_term.term_name
                          }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">LGA</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.lga"
                        @change="get_sync_report_data(filters)"
                      >
                        <option value="">-- choose LGA --</option>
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
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School Type</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.school_type_id"
                        @change="
                          set_showable();
                          get_sync_report_data(filters);
                        "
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
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School Cat.</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.school_category"
                        @change="get_sync_report_data(filters)"
                      >
                        <option value="">-- choose type --</option>
                        <option value="public">Public</option>
                        <option value="aprivate">A.Private</option>
                        <option value="uprivate">U.Private</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Name Filter</span>
                      </div>
                      <input
                        @keyup="get_sync_report_data(filters)"
                        type="text"
                        v-model="filters.search"
                        class="form-control"
                      />
                    </div>
                  </div>
                </div>

                <div class="table-responsive">
                  <table
                    class="table table-striped table-bordered table-hover table-centered"
                  >
                    <thead>
                      <tr>
                        <th width="5%" rowspan="2">#</th>
                        <th rowspan="2">School Details</th>
                        <th class="text-center" :colspan="col_span">
                          Student Data Analysis (Total number of student per
                          class)
                        </th>
                      </tr>
                      <tr>
                        <th width="3%">Class Arms (Registered/Total)</th>
                        <th v-if="show_primary">KG1</th>
                        <!-- <th v-if="show_primary">KG2</th> -->
                        <th v-if="show_primary">NUR1</th>
                        <th v-if="show_primary">NUR2</th>
                        <th v-if="show_primary">PRY1</th>
                        <th v-if="show_primary">PRY2</th>
                        <th v-if="show_primary">PRY3</th>
                        <th v-if="show_primary">PRY4</th>
                        <th v-if="show_primary">PRY5</th>
                        <th v-if="show_primary">PRY6</th>
                        <th v-if="show_junior">JS1</th>
                        <th v-if="show_junior">JS2</th>
                        <th v-if="show_junior">JS3</th>
                        <th v-if="show_senior">SS1</th>
                        <th v-if="show_senior">SS2</th>
                        <th v-if="show_senior">SS3</th>
                        <th>Total Students</th>
                        <th>Total Teachers</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(rpt, index) in report_data.data"
                        :key="index"
                        :class="
                          rpt.TOTAL_CLASS == rpt.TOTAL_SYNC
                            ? 'table-success'
                            : 'table-danger'
                        "
                      >
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="rpt.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ rpt.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ rpt.lganame + " LGA" }}
                                </div>
                                <div class="widget-subheading">
                                  {{ rpt.type }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ rpt.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <th width="3%">
                          {{ rpt.TOTAL_SYNC ? rpt.TOTAL_SYNC : 0 }}/{{
                            rpt.TOTAL_CLASS
                          }}
                        </th>
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_KG1 == 0">{{
                            rpt.TOTAL_SYNC_KG1
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'KG 1');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_KG1 }}</span
                          >
                        </th>
                        <!-- <th v-if="show_primary">{{rpt.TOTAL_SYNC_KG2}}</th> -->
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_NUR1 == 0">{{
                            rpt.TOTAL_SYNC_NUR1
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'NUR 1');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_NUR1 }}</span
                          >
                        </th>
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_NUR2 == 0">{{
                            rpt.TOTAL_SYNC_NUR2
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'NUR 2');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_NUR2 }}</span
                          >
                        </th>
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_PRY1 == 0">{{
                            rpt.TOTAL_SYNC_PRY1
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'PRY 1');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_PRY1 }}</span
                          >
                        </th>
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_PRY2 == 0">{{
                            rpt.TOTAL_SYNC_PRY2
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'PRY 2');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_PRY2 }}</span
                          >
                        </th>
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_PRY3 == 0">{{
                            rpt.TOTAL_SYNC_PRY3
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'PRY 3');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_PRY3 }}</span
                          >
                        </th>
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_PRY4 == 0">{{
                            rpt.TOTAL_SYNC_PRY4
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'PRY 4');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_PRY4 }}</span
                          >
                        </th>
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_PRY5 == 0">{{
                            rpt.TOTAL_SYNC_PRY5
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'PRY 5');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_PRY5 }}</span
                          >
                        </th>
                        <th v-if="show_primary">
                          <span v-if="rpt.TOTAL_SYNC_PRY6 == 0">{{
                            rpt.TOTAL_SYNC_PRY6
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'PRY 6');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_PRY6 }}</span
                          >
                        </th>
                        <th v-if="show_junior">
                          <span v-if="rpt.TOTAL_SYNC_JS1 == 0">{{
                            rpt.TOTAL_SYNC_JS1
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'JSS 1');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_JS1 }}</span
                          >
                        </th>
                        <th v-if="show_junior">
                          <span v-if="rpt.TOTAL_SYNC_JS2 == 0">{{
                            rpt.TOTAL_SYNC_JS2
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'JSS 2');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_JS2 }}</span
                          >
                        </th>
                        <th v-if="show_junior">
                          <span v-if="rpt.TOTAL_SYNC_JS3 == 0">{{
                            rpt.TOTAL_SYNC_JS3
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'JSS 3');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_JS3 }}</span
                          >
                        </th>
                        <th v-if="show_senior">
                          <span v-if="rpt.TOTAL_SYNC_SS1 == 0">{{
                            rpt.TOTAL_SYNC_SS1
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'SSS 1');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_SS1 }}</span
                          >
                        </th>
                        <th v-if="show_senior">
                          <span v-if="rpt.TOTAL_SYNC_SS2 == 0">{{
                            rpt.TOTAL_SYNC_SS2
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'SSS 2');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_SS2 }}</span
                          >
                        </th>
                        <th v-if="show_senior">
                          <span v-if="rpt.TOTAL_SYNC_SS3 == 0">{{
                            rpt.TOTAL_SYNC_SS3
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              getCurrentSchInfo(rpt, 'SSS 3');
                              $bvModal.show('add-class');
                            "
                            >{{ rpt.TOTAL_SYNC_SS3 }}</span
                          >
                        </th>
                        <th>{{ rpt.TOTAL_SYNCED_CLASSES }}</th>
                        <th>
                          <span v-if="rpt.TOTAL_TEACHERS == 0">{{
                            rpt.TOTAL_TEACHERS
                          }}</span>
                          <span
                            class="text-success font-weight-bold"
                            style="cursor: pointer"
                            v-else
                            @click="
                              setCurrent(rpt);
                              $bvModal.show('show-teacher');
                            "
                            >{{ rpt.TOTAL_TEACHERS }}</span
                          >
                        </th>
                        <!-- <td>
                        dkd
                      </td> -->
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card-footer table-responsive">
                <pagination
                  :links="report_data.links"
                  v-on:fetchDataFrom="getNextPage($event)"
                ></pagination>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- view students who joined a live class modal  -->
    <b-modal
      id="lga-analysis"
      size="xl"
      title="Student registration per LGA"
      hide-footer
    >
      <RegistrationPerLga :my_modal="this.$bvModal" :filter="this.filters" />
    </b-modal>

    <b-modal id="add-class" hide-footer title="View Break Down" size="md">
      <div class="main-card card">
        <VueElementLoading
          :active="modalLoading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="grid-menu grid-menu-2col">
          <div class="no-gutters row">
            <div
              class="col-sm-6"
              v-for="(stud, index) in studCount"
              :key="index"
            >
              <div class="p-2">
                <div class="text-center pt-2 pb-2">
                  <i
                    class="text-dark opacity-7 btn-icon-wrapper mb-2"
                    style="font-size: 22px; font-weight: 600"
                    >{{ stud.studentCount }}
                  </i>
                  <div style="font-size: 22px; font-weight: 600">
                    {{ stud.class_name }} {{ stud.desc_name }}
                  </div>
                  <div class="mt-2">
                    <span v-if="stud.teacher">
                      <b>Class Teacher: </b>
                      <a
                        target="_blank"
                        :href="profileLink(stud.teacher.user_id)"
                        >{{ stud.teacher.lname }} {{ stud.teacher.fname }}</a
                      >
                    </span>
                    <span v-else>
                      <p class="text-danger">Class teacher Not Set</p>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </b-modal>

    <b-modal
      id="show-teacher"
      hide-footer
      :title="`Teacher Breakdown for ${current.school_name}`"
      size="md"
    >
      <Teacherbreakdown :filter="this.filters" />
    </b-modal>
  </div>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import RegistrationPerLga from "./RegistrationPerLga";
import Teacherbreakdown from "./Teacherbreakdown.vue";
import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
export default {
  components: {
    PageTitle,
    Pagination,
    VueElementLoading,
    RegistrationPerLga,
    Teacherbreakdown,
    "font-awesome-icon": FontAwesomeIcon,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Student data Analytics",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",

    loading: false,
    downloadLoading: false,
    report_data: {},
    report_analytics: {},
    school_type: {},
    sesTermAll: {},
    localGovt: {},
    show_primary: true,
    show_junior: true,
    show_senior: true,
    col_span: 18,
    modalLoading: false,
    studCount: {},
    current: {},
    filters: {
      search: "",
      lga: "",
      session_term: "",
      school_type_id: "",
      school_category: "",
    },
  }),

  methods: {
    setCurrent(cur) {
      (this.current = cur), (this.filters.school_id = cur.id);
    },
    get_sync_report_data(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("moest.registration.analysis.data");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.report_data = res.data.data.publish_data;
          this.report_analytics = res.data.data.publish_analytics;
          this.report_data.data.forEach((data) => {
            Object.assign(data, {
              TOTAL_SYNCED_CLASSES: data.publish_array.length,
            });
            Object.assign(data, {
              TOTAL_SYNC_KG1: this.getPublishClassCount(data.publish_array, 1),
            });
            Object.assign(data, {
              TOTAL_SYNC_KG2: this.getPublishClassCount(data.publish_array, 2),
            });
            Object.assign(data, {
              TOTAL_SYNC_NUR1: this.getPublishClassCount(data.publish_array, 3),
            });
            Object.assign(data, {
              TOTAL_SYNC_NUR2: this.getPublishClassCount(data.publish_array, 4),
            });
            Object.assign(data, {
              TOTAL_SYNC_PRY1: this.getPublishClassCount(data.publish_array, 5),
            });
            Object.assign(data, {
              TOTAL_SYNC_PRY2: this.getPublishClassCount(data.publish_array, 6),
            });
            Object.assign(data, {
              TOTAL_SYNC_PRY3: this.getPublishClassCount(data.publish_array, 7),
            });
            Object.assign(data, {
              TOTAL_SYNC_PRY4: this.getPublishClassCount(data.publish_array, 8),
            });
            Object.assign(data, {
              TOTAL_SYNC_PRY5: this.getPublishClassCount(data.publish_array, 9),
            });
            Object.assign(data, {
              TOTAL_SYNC_PRY6: this.getPublishClassCount(
                data.publish_array,
                10
              ),
            });
            Object.assign(data, {
              TOTAL_SYNC_JS1: this.getPublishClassCount(data.publish_array, 11),
            });
            Object.assign(data, {
              TOTAL_SYNC_JS2: this.getPublishClassCount(data.publish_array, 12),
            });
            Object.assign(data, {
              TOTAL_SYNC_JS3: this.getPublishClassCount(data.publish_array, 13),
            });
            Object.assign(data, {
              TOTAL_SYNC_SS1: this.getPublishClassCount(data.publish_array, 14),
            });
            Object.assign(data, {
              TOTAL_SYNC_SS2: this.getPublishClassCount(data.publish_array, 15),
            });
            Object.assign(data, {
              TOTAL_SYNC_SS3: this.getPublishClassCount(data.publish_array, 16),
            });
          });
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.get_sync_report_data(this.filters, k);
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
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    calculatePacentage(total, param) {
      try {
        var tot = Math.floor(Math.round((100 * param) / total));
        return tot;
      } catch (error) {
        // console.log(error);
      }
    },
    set_showable() {
      switch (this.filters.school_type_id) {
        case 1:
          this.show_primary = true;
          this.show_junior = false;
          this.show_senior = false;
          // console.log('filters is here',this.filters.school_type_id)
          this.col_span = 12;
          break;
        case 2:
          this.show_primary = false;
          this.show_junior = true;
          this.show_senior = false;
          this.col_span = 6;
          break;
        case 3:
          this.show_primary = false;
          this.show_junior = false;
          this.show_senior = true;
          this.col_span = 6;
          break;
        case 4:
          this.show_primary = false;
          this.show_junior = true;
          this.show_senior = true;
          this.col_span = 9;
          break;

        default:
          this.show_primary = true;
          this.show_junior = true;
          this.show_senior = true;
          this.col_span = 18;
          break;
      }
    },
    getPublishClassCount(arr, classId) {
      let classCount = arr.filter((e) => {
        return e.class_id == classId;
      });

      return classCount.length;
    },
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    getCurrentSchInfo(data, cl) {
      this.modalLoading = true;
      let payload = {
        class_name: cl,
        school_id: data.id,
        session_term_id: this.filters.session_term,
      };

      let uri = this.route("core.structure.school.getStdInfo");
      axios
        .post(uri, payload)
        .then((res) => {
          this.studCount = res.data;
          this.modalLoading = false;
        })
        .catch((err) => {})
        .finally(() => {
          this.modalLoading = false;
        });
    },
    downloadExcel() {
      this.downloadLoading = true;
      let session_selected = this.filters.session_term;
      let session_name = this.sesTermAll.filter(function (el) {
        if (el.id == session_selected) {
          return el;
        }
      });
      // return console.log(session_name)
      axios({
        url: "/moest/download_excel",
        method: "post",
        data: {
          filters: session_name,
          backend_data: this.report_data,
        },
        responseType: "blob",
      }).then((res) => {
        var fileURL = window.URL.createObjectURL(new Blob([res.data]));
        var fileLink = document.createElement("a");

        fileLink.href = fileURL;
        fileLink.setAttribute("download", "STUDENT_ENROLMENT_ANALYSIS.xlsx");
        document.body.appendChild(fileLink);

        fileLink.click();
        this.downloadLoading = false;
      });
    },
  },
  mounted() {
    this.fetchMoestLgas();
    this.getSchoolType();
    this.getAllTerm();
    this.get_sync_report_data();
    this.filters.session_term = this.$page.props.active_session.id;
  },
};
</script>

<style scoped>
.text-success {
  color: #023cc1 !important;
}
</style>

