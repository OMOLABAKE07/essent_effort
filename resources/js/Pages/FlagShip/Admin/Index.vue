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
                Flagship Web Information Setup
              </div>
              <!-- <div class="btn-actions-pane-right actions-icon-btn"></div> -->
            </div>
            <div class="card-body">
              <div class="row mb-3 px-4 my-4">
                <div class="col-md-6 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search School</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                      id=""
                      @keyup="getPaginatedSchools(filters)"
                      placeholder="Search by school name"
                    />
                  </div>
                </div>
              </div>
              <div class="table-responsive">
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
                      <th width="90%">School Deatails</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(dt, index) in schools" :key="index">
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
                                {{ dt.type }} ({{ dt.school_category }})
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ dt.school_code }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td class="">
                        <div class="btn-actions-pane-right actions-icon-btn">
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
                                @click="
                                  setCurrent(dt);
                                  $bvModal.show('manage');
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Manage</span>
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

            <!-- <div class="card-footer table-responsive">
              <pagination
                :links="schools.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div> -->
          </div>
        </div>
      </div>
    </div>

    <!-- Manage School Admin -->
    <b-modal
      id="manage"
      hide-footer
      :title="`MANAGE ${form.school_name} (${form.school_code})`"
      size="xl"
    >
      <ManageDetail
        :my_modal="this.$bvModal"
        :school="form"
        @manage="getPaginatedSchools(filters)"
      />
    </b-modal>
  </div>
</template>
  
  <script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import ManageDetail from "./Partials/ManageDetail.vue";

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
    ManageDetail,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Manage Flagship School Web Information",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",

    school_analytics: {},
    lgas: {},
    school_adm_cat: {},
    school_type: {},
    localGovt: {},
    current_batch: {},
    filters: {},
    generatingCode: false,
    sessions: {},
    lgaLoading: false,
    loading: false,
    analytics_loading: false,
    current: {},
    form: {},
    used_by: {},
    schools: {},
    admCat: {},
    errorMsg: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.form = cur;
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("flagship.admin.get_flagship_schools");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getPaginatedSchools();
  },
};
</script>

  