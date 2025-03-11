<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="row">
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-center">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Sector</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span>
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ skillQualificationAnalytic?.total_sector }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Qualification</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pr-3"
                style="border-left: 1px solid black"
              >
                <span>
                  <span
                    class="ml-3 text-center text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ skillQualificationAnalytic.total_qualification }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">NSQ Level</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span>
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ skillQualificationAnalytic.total_nsq_lvl || 0 }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Available Skills Qualifications
              </div>

              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
                <button
                  class="btn btn-success mr-3"
                  @click="$bvModal.show('create-skill_qua')"
                >
                  <i class="pe-7s-plus mr-2"></i>
                  Add New Skill Area
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div
                  class="table-responsive-sm"
                  v-if="skillQualification.data.length"
                >
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="30%">Sector</th>
                        <th width="10%">Qualification</th>
                        <th width="10%">Date Created</th>
                        <th width="10%">Date Modified</th>
                        <th>Payments</th>

                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(ska, index) in skillQualification.data"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>
                          {{ ska.sector_name }}
                        </td>
                        <td>
                          {{ ska.skill_area_qualification.length }}
                        </td>
                        <td>
                          {{ ska.created_at | moment("D/M/YYYY") }}
                        </td>
                        <td>
                          {{ ska.updated_at | moment("D/M/YYYY") }}
                        </td>
                        <td>
                          <table
                            class="table table-boderless"
                            v-if="
                              ska.skill_area_payments &&
                              ska.skill_area_payments.length
                            "
                          >
                            <tbody>
                              <tr
                                v-for="(sch, i) in ska.skill_area_payments"
                                :key="i"
                              >
                                <td>
                                  {{
                                    sch.payment_schedule.payment_name.name +
                                    "/" +
                                    sch.payment_schedule.payment_revenue
                                      .revenue_name +
                                    "/" +
                                    sch.payment_schedule.payment_gateway.name
                                  }}
                                </td>
                                <td>{{ sch.payment_schedule.amount }}</td>
                              </tr>
                            </tbody>
                          </table>
                          <div class="alert alert-danger" v-else>
                            Payment Not Set
                          </div>
                        </td>
                        <td>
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
                                    setCurrent(ska);
                                    $bvModal.show('edit-skill_qua');
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Edit/View Qua.</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    setCurrent(ska);
                                    $bvModal.show('manage-payments');
                                  "
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Manage Payments</span>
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
                :links="skillQualification.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <b-modal
      id="create-skill_qua"
      size="lg"
      hide-footer
      title="Add New Skill Area"
    >
      <Create :my_modal="this.$bvModal" @dcreate="getPaginatedSkillArea()" />
    </b-modal>
    <b-modal
      id="edit-skill_qua"
      size="lg"
      hide-footer
      title="Edit/View Skill Area"
    >
      <Edit
        :my_modal="this.$bvModal"
        :current="current"
        @dcreate="getPaginatedSkillArea()"
      />
    </b-modal>
    <b-modal
      id="manage-payments"
      size="md"
      hide-footer
      title="Manage Admission payments"
    >
      <Payment
        :skill_area="current"
        @admission-updated="getPaginatedSkillArea()"
        :my_modal="this.$bvModal"
      />
    </b-modal>
  </div>
</template>
  
  <script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import Create from "./Partials/Create";
import Edit from "./Partials/Edit";
import Payment from "./Partials/Payments.vue";

import VueElementLoading from "vue-element-loading";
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
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Create,
    VueElementLoading,
    Edit,
    Payment,
  },
  data() {
    return {
      heading: "Skills Qualification",
      subheading: "Skills Qualification Overview",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      skillQualification: { data: [] },
      filters: {},
      current: {},
      loading: false,
      skillQualificationAnalytic: {},
      currentPg: false,
    };
  },
  methods: {
    getPaginatedSkillArea(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("ogsq.skill_area.fetch_skill_area");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.skillQualification = res.data.data;
          this.getAnalytics();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    setCurrent(data) {
      this.current = data;
    },

    getAnalytics(filters = null) {
      axios
        .post(this.route("ogsq.skill_area.skill_analytic"), {
          filters: filters,
        })
        .then((res) => {
          this.skillQualificationAnalytic = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },

    getNextPage(k) {
      this.getPaginatedSkillArea(this.filters, k);
      this.currentPg = k;
    },
  },
  computed: {},
  mounted() {
    this.getPaginatedSkillArea(this.filters);
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
  
  <style></style>
  