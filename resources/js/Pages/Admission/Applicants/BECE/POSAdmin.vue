<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
     
      <div class="row">
        <div class="col-md-12 col-lg-12 col-xl-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i
                  class="header-icon lnr-apartment mr-3 text-muted opacity-6"
                ></i>
                School Information
                <span class="position-absolute" style="right:10%;" v-if="generatingCode">
                  Generating Code
                  <span class="text-danger fa fa-spinner fa-spin" ></span>
                </span>
              </div>
              <!-- <div class="btn-actions-pane-right actions-icon-btn" v-if="has_permission('core.structure.school.create') || has_permission('core.structure.school.generate_code')">
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                >
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-school')"
                      v-if="has_permission('core.structure.school.create')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Create School</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('upload-school')"
                      v-if="has_permission('core.structure.school.create')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Upload School</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="generateCodeForSchool()"
                      v-if="has_permission('core.structure.school.generate_code')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Generate School Code</span>
                    </button>
                  </div>
                </b-dropdown>
              </div> -->
            </div>
            <div class="card-body">
              <div class="row mb-3 px-4 my-4">
                <div class="col-md-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="
                        getPaginatedPos(filters)
                        getAnalytics(filters)
                      "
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
               
                <div class="col-md-6">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search School</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                      id=""
                      @keyup="getPaginatedPos(filters)"
                      placeholder="Search by school name"
                    />
                  </div>
                </div>
                <!-- <div class="col-md-2 my-3">
                  <b-dropdown
                    no-flip
                    text="Export Data"
                    class="mb-2 mr-2"
                    variant="primary"
                  >
                    <button type="button" tabindex="0" class="dropdown-item">
                      As PDF
                    </button>
                    <button type="button" tabindex="0" class="dropdown-item">
                      As Excel
                    </button>
                  </b-dropdown>
                </div> -->
              </div>
              <div class="table-responsive-sm">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <table
                  class="align-middle my-3 table table-borderless table-striped table-hover m-2"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="25%">School Deatails</th>
                      <th width="25%">Treated By Info</th>
                      <th width="25%">Payment Info</th>
                      <th width="5%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(dt, index) in schools.data" :key="index">
                      <td class="text-muted">{{ index + 1 }}</td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="dt.school_logo"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ dt.school_name }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.lganame }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.type }} ({{dt.school_category}})
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ dt.school_code }}
                              </div>
                              <div class="widget-content-left" v-if="dt.longitude && dt.latitude">
                                <inertia-link :href="'/location/'+dt.schid">
                                    <span class="fa fa-map-marker fa-2x" title="View Location Google Map"></span>
                                </inertia-link>
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>

                      <td>
                        <div class="widget-content p-0" v-if="dt.lname">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="dt.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ dt.lname + ' ' + dt.fname + ' ' + dt.mname }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.email }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.phone }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ dt.userid }}
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="alert alert-danger" v-else>
                          <p>Payment Not Treated</p>
                        </div>
                      </td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="dt.proof_of_payment"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ dt.transaction_batch_id }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.pay_code }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.user_id }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.treated_date }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ dt.no_of_student }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>

                      <td class="">
                        <div
                          class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{
                            'badge-info': dt.transaction_status == 'pending',
                            'badge-success': dt.transaction_status == 'approved',
                            'badge-danger': dt.transaction_status == 'declined',
                          }"
                        >
                          {{ dt.transaction_status }}
                        </div>
                      </td>
                      <td class="">
                        <div class="btn-actions-pane-right actions-icon-btn"
                        v-if="has_permission('core.structure.school.delete') ||
                        has_permission('core.structure.school.manage_class') ||
                        has_permission('core.structure.school.update')
                        ">
                          <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                          >
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <div>
                                <button class="dropdown-item" @click="viewProof(dt); $bvModal.show('pos-proof')">
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span v-if="dt.transaction_status == 'pending'">Treat Payment Proof</span>
                                    <span v-else>Treated</span>
                                </button>
                            </div>
                            

                      
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="card-footer table-responsive">
              <pagination
                :links="schools.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>

      <!-- <b-modal
        id="upload-school-logo"
        hide-footer
        title="Upload School logo"
      >
        <UploadSchooLogo
          :my_modal="this.$bvModal"
          :school="current"
          @school-logo-uploaded="getPaginatedPos(filters)"
        />
      </b-modal> -->
      <!-- create Schoolmodal -->
      <!-- <b-modal id="create-school" hide-footer title="Create School" size="lg">
        <CreateSchool
          :my_modal="this.$bvModal"
          :data="used_by"
          :lgas="localGovt"
          :school_adm_cat="school_adm_cat"
          @school-created="getPaginatedPos(filters)"
        />
      </b-modal> -->
      <!-- edit School modal -->
      <!-- <b-modal id="edit-school" hide-footer title="Edit School" size="lg">
        <EditSchool
          :my_modal="this.$bvModal"
          :current_school="current"
          @school-updated="getPaginatedPos(filters)"
        />
      </b-modal> -->

      <!-- Manage School Admin -->
      <b-modal
        id="pos-proof"
        hide-footer
        title="Manage School Admin"
        size="lg"
      >
        <PosInfo :payment_proof="proof" :my_modal="this.$bvModal" @student-imported="getPaginatedPos" />
      </b-modal>


      <!-- <b-modal id="upload-school" hide-footer title="Upload " size="lg">
        <UploadSchool
          :my_modal="this.$bvModal"
          :lgas="localGovt"
          :school_adm_cat="school_adm_cat"
          :school_type="school_type"
          @school_uploaded="getPaginatedPos"
        />
      </b-modal> -->
    </div>
  </div>
</template>

<script>
import toastr from 'toastr'
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle.vue'
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import VueElementLoading from 'vue-element-loading'
import Sparkline from 'vue-sparklines'
import Pagination from '@/Layout/Components/Pagination'
import PosInfo from './partials/POSInfo.vue'
import { library } from '@fortawesome/fontawesome-svg-core'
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
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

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
  faDotCircle,
)

export default {
  components: {
    VuePerfectScrollbar,
    'font-awesome-icon': FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
    PosInfo
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: 'School Information ',
    subheading: '',
    icon: 'pe-7s-study icon-gradient bg-ripe-malin',

    school_analytics: {},
    lgas: {},
    proof: {},
    school_adm_cat: {},
    school_type: {},
    localGovt: {},
    current_batch: {},
    filters: {},
    generatingCode: false,
    lgaLoading: false,
    loading: false,
    analytics_loading: false,
    current: {},
    form: {},
    used_by: {},
    schools: {},
    admCat: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.current = cur
    },
    getPaginatedPos(filters = null, url = false) {
      this.loading = true
      
    //   let uri = url ? url : this.route('core.structure.school.paginated')
    
      let uri = url ? url : this.route('admission.client.bece.pos-verify.paginated')
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data
          }
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false
        })
    },
    getSchoolType() {
      var url = this.route('core.structure.school.type')
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data
        })
        .catch((err) => {})
    },
    viewProof(data){
        this.proof = data
    },
    getSchoolAdmissionCategory() {
      var url = this.route(
        'core.structure.school.get_school_admission_category',
      )
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data
        })
        .catch((err) => {})
    },
    fetchMoestLgas() {
      let url = this.route('api.get_moest_lga')
      axios.get(url).then((res) => {
        this.localGovt = res.data
      })
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedPos(this.filters, k)
    },

    deleteSchool(id) {
      this.$swal({
        icon: 'warning',
        title: 'Delete School',
        text: 'Are you sure you want to Perform this operation ? ',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes Continue!',
        cancelButtonText: 'No, Exit!',
        cancelButtonColor: '#d92550',
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true
          axios
            .delete('../structure/school/delete/' + id)
            .then((res) => {
              toastr.success('School Deleted Successfully')
              this.getPaginatedPos()
            })
            .catch((err) => {
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => {
              this.loading = false
            })
        } else {
          this.$swal('Cancelled', 'Operation Cancelled', 'info')
          this.loading = false
        }
      })
    },
    generateKeys(id) {
      this.$swal({
        icon: 'warning',
        title: 'Generate School Keys',
        text: 'Are you sure you want to Perform this operation ? ',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes Continue!',
        cancelButtonText: 'No, Exit!',
        cancelButtonColor: '#d92550',
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true
          axios
            .post('../structure/school/generate-keys/' + id)
            .then((res) => {
              toastr.success('School Keys Generated Successfully')
              this.getPaginatedPos()
            })
            .catch((err) => {
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => {
              this.loading = false
            })
        } else {
          this.$swal('Cancelled', 'Operation Cancelled', 'info')
          this.loading = false
        }
      })
    },

    generateCodeForSchool() {
      this.$swal({
        icon: 'warning',
        title: 'Generate School Code',
        text: 'Are you sure you want to Perform this operation ?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes Continue!',
        cancelButtonText: 'No, Exit!',
        cancelButtonColor: '#d92550',
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.generatingCode = true;
          let url = this.route('core.structure.school.generate_code')
          axios
            .get(url)
            .then((res) => {
              toastr['success']('School Code Generated Successfully', 'Success')
              this.getPaginatedPos();
            })
            .catch((err) => {
              this.$swal("Error", "Error Generating School Code", "error");
            })
            .finally(() => {
              this.generatingCode = false
            })
        } else {
          this.$swal('Cancelled', 'Operation Cancelled', 'info')
          this.loading = false
        }
      })
    },
    downloadCodeForSchool() {
      axios({
        url: '/school/download',
        method: 'post',
        data: this.filter,
        responseType: 'blob',
      })
        .then((res) => {
          var fileURL = window.URL.createObjectURL(new Blob([res.data]))
          var fileLink = document.createElement('a')

          fileLink.href = fileURL
          fileLink.setAttribute(
            'download',
            this.$page.props.active_session.session_name + '_schools.xlsx',
          )
          document.body.appendChild(fileLink)

          fileLink.click()
        })
        .catch((err) => {
          this.loading = false
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false
        })
    },

    getAnalytics(filters = null) {
      this.analytics_loading = true
      axios
        .post(this.route('core.structure.school.analytics'), {
          filters: filters,
        })
        .then((res) => {
          this.school_analytics = res.data.data
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false
          this.analytics_loading = false
        })
    },
  },
  mounted() {
    this.fetchMoestLgas()
    this.getAnalytics()
    this.getPaginatedPos()
    this.getSchoolType()
    this.getSchoolAdmissionCategory()
  },
}
</script>
<style scoped>
.widget-chart {
  text-align: center;
  padding: 1.5rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
</style>
