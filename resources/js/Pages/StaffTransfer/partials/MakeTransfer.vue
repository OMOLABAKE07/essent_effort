<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Initiate Transfer &nbsp;
          <b-badge href="#" variant="info" id="subTchManager" pill
            ><i class="fa fa-question" aria-hidden="true"></i
          ></b-badge>
        </div>
        <b-popover
          :target="'subTchManager'"
          :placement="'right'"
          title="Initiate Transfer"
          triggers="hover focus"
          :content="'Kindly, Transfer pick staff to transfer from a school to another school with ease'"
        >
        </b-popover>

        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <!-- table -->
              <div class="card-body">
                <div
                  class="rosw mb-4 d-sm-none d-md-flex justify-content-between"
                >
                  <div class="cosl-md-4 ml-2 mr-0">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                      <div class="widget-chart-content p-2">
                        <div class="widget-chart-flex">
                          <div class="widget-title" style="padding-right: 20px">
                            <span class=" text-center" style="color: #969ABE !important; font-weight: 700 !important;">
                              Active Teachers
                            </span>
                            <span
                              class="widget-numbers text-dark text-center acttxt" style="font-weight: 800 !important; font-size: 12px !important"
                            >
                              {{ teacher_analytics && teacher_analytics.total}}
                            </span>
                          </div>
                          <div
                            class="widget-subtitle opacity-7 pl-3"
                            style="border-left: 1px solid black; padding-left: 20px"
                          >
                            <span>
                              Pry. -
                              <span
                                class="ml-3 text-right text-danger"
                                style="font-weight: 500; font-size: 12px"
                              >
                                {{
                                  teacher_analytics && teacher_analytics.pry
                                }}
                              </span>
                            </span>
                            <br />
                            <span>
                              Jnr. -
                              <span
                                class="ml-3 text-right text-danger"
                                style="font-weight: 500; font-size: 12px"
                              >
                                {{
                                   teacher_analytics && teacher_analytics.junior
                                }}
                              </span>
                            </span>
                            <br />
                            <span>
                              Snr. -
                              <span
                                class="ml-3 text-right text-danger"
                                style="font-weight: 500; font-size: 12px"
                              >
                                {{
                                  teacher_analytics && teacher_analytics.senior
                                }}
                              </span>
                            </span>
                            <br />
                            <span>
                              Cmb. -
                              <span
                                class="ml-2 text-right text-danger"
                                style="font-weight: 500; font-size: 12px"
                              >
                                {{
                                  teacher_analytics && teacher_analytics.comb
                                }}
                              </span>
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="cosl-md-4 ml-2 mr-0">
                    <div
                      class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
                    >
                      <div class="widget-content p-0 pr-1">
                        <div class="widget-content-outer">
                          <div
                            class="widget-content-left fsize-1 mb-3 border-botom pt-4"
                          >
                            <div class="text-muted text-center opacity-6 pb-2">
                              <strong class="text-dark htxt" style="font-size: 13 !important;"
                                >Primary School</strong
                              >
                            </div>
                          </div>

                          <div class="widget-content-wrapper px-2">
                            <div class="widget-content-left pr-2 fsize-1">
                              <div
                                class="widget-numbers mt-0 fsize-3 text-success percent"
                              >
                                {{ Math.floor(teacher_analytics.primaryInitiated / teacher_analytics.totalInitiated * 100)}}%
                              </div>
                            </div>

                            <div class="widget-content-right mt-2">
                              <div class="progress-bar-xs progress">
                                <div
                                  class="progress-bar bg-success"
                                  style="background: #735087 !important"
                                  role="progressbar"
                                  :aria-valuenow="
                                    teacher_analytics && teacher_analytics.primaryInitiated
                                  "
                                  aria-valuemin="0"
                                  aria-valuemax="100"
                                  :style="{ width: (teacher_analytics.primaryInitiated / teacher_analytics.totalInitiated * 100) + '%' }"
                                ></div>
                                
                              </div>
                              <span class="mt-1" style="display: inline-block">
                                <span class="h4 text-success"
                                  >
                                  <i style="color: #c29d9d; font-size: 12px">

                                  {{
                                    Number(
                                      teacher_analytics && teacher_analytics.primaryInitiated 
                                    ).toLocaleString()
                                  }}
                                  out of
                                  {{
                                    Number(
                                      teacher_analytics && teacher_analytics.totalInitiated 
                                    ).toLocaleString()
                                  }}
                                  </i>
                                  <span class="text-dark" style="font-size: 12px">
                                    Treated
                                  </span>
                                </span>
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="cosl-md-4 ml-2 mr-0">
                    <div
                      class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
                    >
                      <div class="widget-content p-0 pr-1">
                        <div class="widget-content-outer">
                          <div
                            class="widget-content-left fsize-1 mb-3 border-botom pt-4"
                          >
                            <div class="text-muted text-center opacity-6 pb-2">
                              <strong class="text-dark htxt" style="font-size: 13 !important;"
                                >Junior School</strong
                              >
                            </div>
                          </div>

                          <div class="widget-content-wrapper">
                            <div class="widget-content-left pr-2 fsize-1">
                              <div
                                class="widget-numbers mt-0 fsize-3 text-success percent"
                              >
                              {{ Math.floor(teacher_analytics.JuniorInitiated / teacher_analytics.totalInitiated * 100)}}%
                              </div>
                            </div>
                            <div class="widget-content-right w-100 mt-2">
                              <div class="progress-bar-xs progress">
                                <div
                                  class="progress-bar bg-success"
                                  style="background: #735087 !important"
                                  role="progressbar"
                                  :aria-valuenow="
                                     teacher_analytics && teacher_analytics.JuniorInitiated
                                  "
                                  aria-valuemin="0"
                                  aria-valuemax="100"
                                  :style="{ width: (teacher_analytics.JuniorInitiated / teacher_analytics.totalInitiated * 100) + '%' }"
                                ></div>
                                <!--  -->
                              </div>
                              <span
                                class="text-center mt-1"
                                style="display: inline-block"
                              >
                                <span class="h4 text-success"
                                  >
                                  <i style="color: #c29d9d; font-size: 12px">

                                  {{
                                    Number(
                                      teacher_analytics && teacher_analytics.JuniorInitiated 
                                    ).toLocaleString()
                                  }}
                                  out of
                                  {{
                                    Number(
                                      teacher_analytics && teacher_analytics.totalInitiated 
                                    ).toLocaleString()
                                  }}
                                  </i>
                                  <span class="text-dark" style="font-size: 12px">
                                    Treated
                                  </span>
                                </span>
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="cosl-md-4 ml-2 mr-0">
                    <div
                      class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
                    >
                      <div class="widget-content p-0  pr-1">
                        <div class="widget-content-outer">
                          <div
                            class="widget-content-left fsize-1 mb-3 border-botom pt-4"
                          >
                            <div class="text-muted text-center opacity-6 pb-2">
                              <strong class="text-dark htxt" style="font-size: 13 !important;"
                                >Secondary School</strong
                              >
                            </div>
                          </div>

                          <div class="widget-content-wrapper">
                            <div class="widget-content-left pr-2 fsize-1">
                              <div
                                class="widget-numbers mt-0 fsize-3 text-success percent"
                              >
                              {{ Math.floor(teacher_analytics.SeniorInitiated / teacher_analytics.totalInitiated * 100)}}%
                              </div>
                            </div>
                            <div class="widget-content-right w-100 mt-2">
                              <div class="progress-bar-xs progress">
                                <div
                                  class="progress-bar bg-success"
                                  style="background: #735087 !important"
                                  role="progressbar"
                                  :aria-valuenow="
                                     teacher_analytics && teacher_analytics.SeniorInitiated
                                  "
                                  aria-valuemin="0"
                                  aria-valuemax="100"
                                  :style="{ width: (teacher_analytics.SeniorInitiated / teacher_analytics.totalInitiated * 100) + '%' }"
                                ></div>
                                <!--  -->
                              </div>
                              <span
                                class="text-center mt-1"
                                style="display: inline-block"
                              >
                                <span class="h4 text-success"
                                  >
                                  <i style="color: #c29d9d; font-size: 12px">

                                  {{
                                    Number(
                                      teacher_analytics && teacher_analytics.SeniorInitiated 
                                    ).toLocaleString()
                                  }}
                                  out of
                                  {{
                                    Number(
                                      teacher_analytics && teacher_analytics.totalInitiated 
                                      
                                    ).toLocaleString()
                                  }}
                                  </i>
                                  <span class="text-dark" style="font-size: 12px">
                                    Treated
                                  </span>
                                </span>
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="cosl-md-4 ml-2">
                    <div
                      class="card-shadow mb-3 widget-chart widget-chart2 text-left card"
                    >
                      <div class="widget-content p-0 pr-1">
                        <div class="widget-content-outer">
                          <div
                            class="widget-content-left fsize-1 mb-3 border-botom pt-4"
                          >
                            <div class="text-muted text-center opacity-6 pb-2">
                              <strong class="text-dark htxt" style="font-size: 13 !important;">Combined </strong>
                            </div>
                          </div>

                          <div class="widget-content-wrapper">
                            <div class="widget-content-left pr-2 fsize-1">
                              <div
                                class="widget-numbers mt-0 fsize-3 text-success percent"
                              >
                              {{ Math.floor(teacher_analytics.combinedInitiated / teacher_analytics.totalInitiated * 100)}}%
                              </div>
                            </div>
                            <div class="widget-content-right w-100 mt-2">
                              <div class="progress-bar-xs progress">
                                <div
                                  class="progress-bar bg-success"
                                  style="background: #735087 !important"
                                  role="progressbar"
                                  :aria-valuenow="
                                    teacher_analytics && teacher_analytics.combinedInitiated
                                  "
                                  aria-valuemin="0"
                                  aria-valuemax="100"
                                   :style="{ width: (teacher_analytics.combinedInitiated / teacher_analytics.totalInitiated * 100) + '%' }"
                                ></div>
                                <!--  -->
                              </div>
                              <span
                                class="text-center mt-1"
                                style="display: inline-block"
                              >
                                <span class="h4 text-successg"
                                  >
                                  <i style="color: #c29d9d; font-size: 12px">

                                  {{
                                    Number(
                                      teacher_analytics && teacher_analytics.combinedInitiated 
                                    ).toLocaleString()
                                  }}
                                  out of
                                  {{
                                    Number(
                                      teacher_analytics && teacher_analytics.totalInitiated 
                                    ).toLocaleString()
                                  }}
                                  </i>
                                  <span class="text-dark" style="font-size: 12px">
                                    Treated
                                  </span>
                                </span>
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Staff Type Filter</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.user_type"
                        @change="getPaginatedTeachers(filters)"
                      >
                        <option value="">--select--</option>
                        <option value="non_teaching">Non teaching</option>
                        <option value="teaching">Teaching</option>
                      </select>
                    </div>
                  </div>
                  <div
                    class="col-md-4 mb-2"
                    v-if="$page.props.auth.user.user_type_id == 1"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School LGA</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.lga"
                        @change="
                          getSchool(filters);
                          getPaginatedTeachers(filters);
                        "
                      >
                        <option value="">--Choose LGA--</option>
                        <option
                          v-for="lga in lgas"
                          :value="lga.id"
                          :key="lga.id"
                        >
                          {{ lga.lganame }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div
                    class="col-md-4 mb-2"
                    v-if="$page.props.auth.user.user_type_id == 1"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School type</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.school_type"
                        @change="
                          getSchool(filters);
                          getPaginatedTeachers(filters);
                        "
                      >
                        <option value="">--Choose LGA--</option>
                        <option
                          v-for="sch_t in school_type"
                          :value="sch_t.id"
                          :key="sch_t.id"
                        >
                          {{ sch_t.type }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="row mb-3">
                  <div
                    class="col-md-4 mb-2"
                    v-if="$page.props.auth.user.user_type_id == 1"
                  >
                    <v-select
                      label="school_name"
                      v-model="filters.school_id"
                      :options="schools"
                      @input="getPaginatedTeachers(filters)"
                    ></v-select>
                  </div>
                  <div class="col-md-4 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Search by name</span>
                      </div>
                      <input
                        type="text"
                        name=""
                        id=""
                        class="form-control"
                        v-model="filters.search"
                        @input="getPaginatedTeachers(filters)"
                      />
                    </div>
                  </div>
                </div>
              </div>
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive-sm" v-if="teachers.data.length">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="45%">Basic Info</th>
                        <th width="45%">School</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(tch, index) in teachers.data" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="tch.image"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    tch.lname +
                                    " " +
                                    tch.fname +
                                    " " +
                                    tch.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.email }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.phone }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ tch.userid }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="tch.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ tch.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.lganame + " LGA" }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.school_type }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ tch.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>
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
                              <!-- <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('make-transfer');
                                    staff_no = tch.userid;
                                  "
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                  ></i>
                                  <span>Initiate Transfer</span>
                                </button>
                              </div> -->
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('make-transfer2');
                                    staff_no = tch.userid;
                                    staff_detail = tch;
                                  "
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                  ></i>
                                  <span>Initiate Transfer </span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="teachers.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Transfer TEACHER  Modal -->
    <!-- <b-modal id="make-transfer" size="lg" hide-footer title="Initiate Transfer">
      <Transfer
        :my_modal="this.$bvModal"
        :staff_no="staff_no"
        @transfer-created="getPaginatedTeachers()"
      />
    </b-modal> -->
    <b-modal
      id="make-transfer2"
      size="xl"
      hide-footer
      title="Initiate Transfer"
    >
      <Transfer2
        :my_modal="this.$bvModal"
        :staff_no="staff_no"
        :staff_detail="staff_detail"
        @transfer-created="getPaginatedTeachers()"
      />
    </b-modal>
    <!-- END Transfer TEACHER  Modal -->
  </div>
</template>

<script>
// import Transfer from "./Transfer";
import Transfer2 from "./Transfer2";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import vSelect from "vue-select";
import Pagination from "@/Layout/Components/Pagination";
export default {
  components: {
    // Transfer,
    Transfer2,
    toastr,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    "v-select": vSelect,
    VueElementLoading,
  },
  data: () => ({
    heading: "STAFF TRANSFER",
    subheading: "Transfer Staff to other schools",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    quickTransfer: { data: [] },
    currentTab: "tab1",
    my_modal: Object,

    current_users: null,
    teachers: { data: [] },
    user_types: {},
    school_type: {},
    schools: [],
    current: {},
    filters: {},
    edit_teacher: {},
    loading: false,
    sch_n: "",
    password: "",
    sts: false,
    lgas: "",
    staff_no: "",
    counts: {},
    teacher_analytics: {},
    analytics: {},
    school_analytics: {},
    staff_detail: {},
  }),
  methods: {
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    closeMe() {
      this.$bvModal.hide("make-transfer");
    },
    getPaginatedTeachers(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.users.teachers.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.teachers = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    TeacherAnalyticData(filters=null,  url = false){
      this.loading = true;
      let uri = url ? url : this.route("core.users.teachers.teachers-analytics");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.teacher_analytics = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getCurrent(data) {
      this.edit_teacher = data;
    },
    getUserType() {
      this.loading = true;
      axios
        .get(route("core.users.get_user_type"))
        .then((res) => {
          this.user_types = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    TeachersAnalytics(data) {
      this.sch_n = data.name;
      this.filters.school_id = data.id;
      this.sts = true;
      this.getPaginatedTeachers(this.filters);
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    reset() {
      this.filters.school_id = null;
      this.sts = false;
      this.getPaginatedTeachers(this.filters);
    },
    getSchool(filters = null) {
      this.loading = true;
      let uri = this.route("staff_transfer.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
          window.stop();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.getPaginatedTeachers(this.filters, k);
    },
  },
  mounted() {
    this.getSchoolType();
    this.getUserType();
    this.getPaginatedTeachers();
    this.fetchMoestLgas();
    this.TeacherAnalyticData()
  },
};
</script>

<style scoped>
.h4 {
  font-size: 9px;
  color: #020202 !important;
  font-weight: 500 !important;
}
.htxt {
  font-size: 13px !important;
  color: #020202 !important;
  font-weight: 600 !important;
}
.border-botom {
  border-bottom: 1px solid #b4b4b4 !important;
  width: 100% !important;
}
.percent {
  font-size: 11px !important;
  color: #020202 !important;
  font-weight: 400 !important;
}
.widget-chart {
  padding-bottom: 0.2rem !important;
  padding-left: 0.2rem !important;
  padding-right: 0.2rem !important;
  padding-top: 0px !important;

  height: 100% !important;
}
.acttxt {
  font-size: 13px !important;
  color: #020202 !important;
  font-weight: 500 !important;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}
.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 9px !important;
  display: block;
  line-height: 1;
}
</style>