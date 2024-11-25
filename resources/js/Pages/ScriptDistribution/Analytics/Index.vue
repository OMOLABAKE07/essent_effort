<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <div class="row">
        <VueElementLoading
          :active="analyticsLoading"
          spinner="line-scale"
          color="var(--primary)"
        />
      </div>
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Bece Analytics &nbsp;
          <b-badge href="#" variant="info" id="subTchManager" pill
            ><i class="fa fa-question" aria-hidden="true"></i
          ></b-badge>
        </div>
        <b-popover
          :target="'subTchManager'"
          :placement="'right'"
          title="Analytics"
          triggers="hover focus"
          :content="'View Analytics '"
        >
        </b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <b-row>
                <b-col lg="12">
                  <div class="main-card mb-3 mt-3 card">
                    <VueElementLoading
                      :active="loading"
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
                        Report
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-3 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Session</span>
                            </div>
                            <select
                              @change="fetchLgas(filters)"
                              class="form-control custom-select"
                              v-model="filters.ses_id"
                            >
                              <option value="">-- Select Session --</option>
                              <option
                                v-for="ses_term in session"
                                :key="ses_term.id"
                                :value="ses_term.id"
                              >
                                {{ ses_term.session_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Local Government</span
                              >
                            </div>
                            <select
                              @change="showCategoryOptions"
                              class="form-control custom-select"
                              v-model="filters.local_govt_id"
                            >
                              <option value="">-- Select LGA --</option>
                              <option
                                v-for="lga in lgas"
                                :key="lga.id"
                                :value="lga.id"
                              >
                                {{ lga.lganame }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div
                          id="showStatus"
                          class="col-md-3 mb-3"
                          v-if="showStatus"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >School Category</span
                              >
                            </div>
                            <select
                              @change="showTypeOptions()"
                              class="form-control custom-select"
                              v-model="filters.category"
                            >
                              <option value="">-- Select Category --</option>
                              <option value="public">Public</option>
                              <option value="aprivate">A.Private</option>
                              <option value="uprivate">U.Private</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3 mb-3" v-if="showType">
                          <button class="btn btn-success">Print Bulk</button>
                        </div>
                      </div>
                      <br />
                      <div class="mb-3 card">
                        <h5>Result</h5>
                      </div>
                      <!-- <div class="d-block text-right" v-if="schools && schools.links">
                                    <pagination :links="schools.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                                </div> -->
                    </div>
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
import Pagination from "@/Layout/Components/Pagination";
import Sparkline from "vue-sparklines";

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Sparkline,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Bece Result Printing",
      subheading: " Print Bece Dossiers",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      session: {},
      lgas: {},
      filters: { local_govt_id: "", category: "", type: "" },
      loading: false,
      analyticsLoading: false,
      uploadedDataLoading: false,
      local_govt: {},
      students: {},
      schools: [],
      subjects: [],
      allData: [],
      showStatus: false,
      showType: false,
      analytic: 678,
      totalApplicants_combined: 0,
      totalApplicants_junior: 0,
      userType: 0,
      totalUploadedResultJunior: 0,
      totalUploadedResultCombined: 0,
      current: {},
      sch_id: {},
      session: {},
      school_name: {},
      subject_name: {},
      exam_type: {},
      script: {},
    };
  },

  methods: {
    // setValueToFilter(filter){
    //     this.filters.clicked_search = filter;
    //     this.fetchData(this.filters)
    // },
    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session = res.data;
          this.filters.ses_id = this.$page.props.active_session.session_id;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    fetchLgas(filters) {
      let url = this.route("api.get_moest_lga");
      axios
        .get(url, { filters: filters })
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {
          // this.schMappingLoading = false;
        });
    },
    showCategoryOptions() {
      this.showStatus = true;
      this.filters.category = "";
      this.filters.type = "";
    },
    showTypeOptions() {
      this.showType = true;
      this.filters.type = "";
    },
    fetchData(filters = null, url = false) {
      this.get_total_uploaded_std();
      this.get_total_applicants();
      this.loading = true;
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.bece.script_distribution.admin.report.get_school_data"
          );
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.schools = res.data.schools;
          this.loading = false;
          // console.log(this.schools)
        })
        .catch((err) => {
          toastr.error("Unable to fetch Data");
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getAllSession();
    this.filters.ses_id = this.$page.props.active_session.session_id;
    this.fetchLgas(this.$page.props.active_session.session_id);
    this.filters.staff_type =
      this.$page.props.auth.user.ministry_staff.staff_type;
    this.filters.zonal_lga_id =
      this.$page.props.auth.user.ministry_staff.zonal_lga_id;
    this.userType = this.$page.props.auth.user.ministry_staff.staff_type;
  },
};
</script>
<style scoped>
</style>
