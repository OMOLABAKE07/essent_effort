<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div>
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
                  <span class="text-dark"
                    >SPA published: {{ ana.TOTAL_SPA_COMPL }}</span
                  >
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left pr-2 fsize-1">
                      <div class="widget-numbers mt-0 fsize-1 text-danger">
                        {{
                          calculatePacentage(
                            ana.TOTAL_ARMS,
                            ana.TOTAL_SPA_COMPL
                          ) + "%"
                        }}
                      </div>
                    </div>
                    <div class="widget-content-right w-100">
                      <div class="progress-bar-xs progress">
                        <div
                          class="progress-bar bg-danger"
                          role="progressbar"
                          :aria-valuenow="
                            calculatePacentage(
                              ana.TOTAL_ARMS,
                              ana.TOTAL_SPA_COMPL
                            ) + '%'
                          "
                          aria-valuemin="0"
                          aria-valuemax="100"
                          :style="
                            'width:' +
                            calculatePacentage(
                              ana.TOTAL_ARMS,
                              ana.TOTAL_SPA_COMPL
                            ) +
                            '%'
                          "
                        ></div>
                      </div>
                    </div>
                  </div>
                  <span class="text-dark"
                    >School Head Published: {{ ana.TOTAL_HOS_COMPL }}</span
                  >
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left pr-2 fsize-1">
                      <div class="widget-numbers mt-0 fsize-1 text-alternate">
                        {{
                          calculatePacentage(
                            ana.TOTAL_ARMS,
                            ana.TOTAL_HOS_COMPL
                          ) + "%"
                        }}
                      </div>
                    </div>
                    <div class="widget-content-right w-100">
                      <div class="progress-bar-xs progress">
                        <div
                          class="progress-bar bg-alternate"
                          role="progressbar"
                          :aria-valuenow="
                            calculatePacentage(
                              ana.TOTAL_ARMS,
                              ana.TOTAL_HOS_COMPL
                            ) + '%'
                          "
                          aria-valuemin="0"
                          aria-valuemax="100"
                          :style="
                            'width:' +
                            calculatePacentage(
                              ana.TOTAL_ARMS,
                              ana.TOTAL_HOS_COMPL
                            ) +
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
          <div class="col-sm-12">
            <div class="mb-3 card">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                  </i>
                  Dossier/Broadsheet publish Analysis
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
                        @change="get_pub_report_data(filters)"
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
                        @change="get_pub_report_data(filters)"
                      >
                        <option value="">-- choose type --</option>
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
                          get_pub_report_data(filters);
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
                        @change="get_pub_report_data(filters)"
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
                        <th class="text-center" colspan="18">
                          Publish Analysis (No. of Arms / No. of Fully Published
                          (Total SPA | Total HOS))
                        </th>
                      </tr>
                      <tr>
                        <th>Class Arms</th>
                        <th v-if="show_primary">KG1</th>
                        <th v-if="show_primary">KG2</th>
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
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(rpt, index) in report_data.data"
                        :key="index"
                        :class="
                          rpt.TOTAL_CLASS == rpt.TOTAL_COMPL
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
                                  width="35"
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
                              <div
                                width="25"
                                class="widget-content-right d-flex align-items-right"
                              >
                                <div class="badge badge-danger mb-3">
                                  {{ rpt.school_code }}
                                </div>
                                <a
                                  :href="'/location/' + rpt.id"
                                  target="_blank"
                                  title="School's Geographical Location"
                                >
                                  <i
                                    class="vsm-icon fa fa-map-marker fa-2x ml-3"
                                  ></i>
                                </a>
                              </div>
                            </div>
                          </div>
                        </td>
                        <th>
                          {{ rpt.TOTAL_COMPL ? rpt.TOTAL_COMPL : 0 }}/{{
                            rpt.TOTAL_CLASS
                          }}
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_KG1_COMPL }}/{{ rpt.TOTAL_KG1 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="KG1 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_KG2_COMPL }}/{{ rpt.TOTAL_KG2 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="KG2 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_NUR1_COMPL }}/{{ rpt.TOTAL_NUR1 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="NUR1 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_NUR2_COMPL }}/{{ rpt.TOTAL_NUR2 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="NUR2 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_PRY1_COMPL }}/{{ rpt.TOTAL_PRY1 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="PRY1 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_PRY2_COMPL }}/{{ rpt.TOTAL_PRY2 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="PRY2 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_PRY3_COMPL }}/{{ rpt.TOTAL_PRY3 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="PRY3 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_PRY4_COMPL }}/{{ rpt.TOTAL_PRY4 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="PRY4 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_PRY5_COMPL }}/{{ rpt.TOTAL_PRY5 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="PRY5 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_primary">
                          <div class="mb-3">
                            {{ rpt.TOTAL_PRY6_COMPL }}/{{ rpt.TOTAL_PRY6 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="PRY6 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_junior">
                          <div class="mb-3">
                            {{ rpt.TOTAL_JS1_COMPL }}/{{ rpt.TOTAL_JS1 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="JS1 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_junior">
                          <div class="mb-3">
                            {{ rpt.TOTAL_JS2_COMPL }}/{{ rpt.TOTAL_JS2 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="JS2 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_junior">
                          <div class="mb-3">
                            {{ rpt.TOTAL_JS3_COMPL }}/{{ rpt.TOTAL_JS3 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="JS3 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_senior">
                          <div class="mb-3">
                            {{ rpt.TOTAL_SS1_COMPL }}/{{ rpt.TOTAL_SS1 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="SS1 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_senior">
                          <div class="mb-3">
                            {{ rpt.TOTAL_SS2_COMPL }}/{{ rpt.TOTAL_SS2 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="SS2 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th v-if="show_senior">
                          <div class="mb-3">
                            {{ rpt.TOTAL_SS3_COMPL }}/{{ rpt.TOTAL_SS3 }}
                          </div>
                          <div>
                            <a
                              style="cursor: pointer"
                              v-if="
                                has_permission('core.users.teachers.login_as')
                              "
                              @click="doLoginAsForSchoolResult(rpt.teachers)"
                              target="_blank"
                              title="SS3 Class Result"
                              ><i
                                class="vsm-icon fa fa-file-text-o fa-1x ml-1 result_hover"
                              ></i
                            ></a>
                          </div>
                        </th>
                        <th>
                          <div class="btn-actions-pane-right text-capitalize">
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content" class="fa fa-th">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="
                                    has_permission(
                                      'core.users.teachers.login_as'
                                    )
                                  "
                                  @click="doLoginAs(rpt.teachers)"
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <a
                                    style="width: 100% !important"
                                    class="profile"
                                    target="_blank"
                                    >Login As SPA</a
                                  >
                                </button>
                              </div>
                            </b-dropdown>
                          </div>

                          <!-- <button class="btn btn-info">Login As</button> -->
                        </th>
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
  </div>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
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
    "font-awesome-icon": FontAwesomeIcon,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Dossier/Broadsheet Publish Report",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",

    loading: false,
    report_data: {},
    report_analytics: {},
    school_type: {},
    sesTermAll: {},
    localGovt: {},
    show_primary: true,
    show_junior: true,
    show_senior: true,
    col_span: 17,
    filters: {
      search: "",
      session_term: 19, //this.$page.props.active_session.id,
      school_type_id: "",
    },
  }),

  methods: {
    get_pub_report_data(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : route("result.admin.broadsheet2.publish.analysis.data");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.report_data = res.data.data.publish_data;
          this.report_analytics = res.data.data.publish_analytics;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.get_pub_report_data(this.filters, k);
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
          this.col_span = 11;
          break;
        case 2:
          this.show_primary = false;
          this.show_junior = true;
          this.show_senior = false;
          this.col_span = 4;
          break;
        case 3:
          this.show_primary = false;
          this.show_junior = false;
          this.show_senior = true;
          this.col_span = 4;
          break;
        case 4:
          this.show_primary = false;
          this.show_junior = true;
          this.show_senior = true;
          this.col_span = 7;
          break;

        default:
          this.show_primary = true;
          this.show_junior = true;
          this.show_senior = true;
          this.col_span = 17;
          break;
      }
    },

    doLoginAs(rec) {
      this.$swal({
        icon: "info",
        title:
          "Login As " +
          rec[0].user.fname +
          " " +
          rec[0].user.mname +
          " " +
          rec[0].user.lname,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: { id: rec[0].user_id },
            onFinish: (page) => {
              location.href = "/dashboard";
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    doLoginAsForSchoolResult(rec) {
      this.$swal({
        icon: "info",
        title: "Login To View Class Result",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: { id: rec[0].user_id },
            onFinish: (page) => {
              location.href = "/result/reportsheet";
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  mounted() {
    this.fetchMoestLgas();
    this.getSchoolType();
    this.getAllTerm();
    this.get_pub_report_data();
  },
};
</script>

<style>
.result_hover:hover {
  color: green;
}
</style>
