<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Training Centre Distribution
              </div>

              <!-- <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
                <button
                  class="btn btn-success mr-3"
                  @click="$bvModal.show('create-skill_qua')"
                >
                  <i class="pe-7s-plus mr-2"></i>
                  Add New Skill Area
                </button>
              </div> -->
            </div>
            <div class="card-body">
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive-sm" v-if="trainCenter.data.length">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="32%">Organization</th>
                        <th width="9%">Skills Area</th>
                        <th width="12%">Qualifications</th>
                        <th width="10%">Local Gov</th>
                        <th width="10%">Status</th>
                        <th width="17%">Coordinator Details</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(center, index) in trainCenter.data"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>
                          {{ center?.org_name }}
                        </td>
                        <td>
                          {{ center?.trade_selection_count }}
                        </td>
                        <td>
                          {{ center?.total_qualifications }}
                        </td>
                        <td>
                          {{ center?.lga?.lganame }}
                        </td>
                        <td>
                          <span
                            class="badge"
                            :class="{
                              'badge-danger': center.status == 'rejected',
                              'badge-success': center.status == 'approved',
                            }"
                          >
                            {{ center.status }}
                          </span>
                        </td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <!-- <div class="widget-content-left mr-3">
                                <img
                                  :src="
                                    center?.coordinator?.image +
                                    '?timestamp=' +
                                    Date.now()
                                  "
                                  width="42"
                                  height="50"
                                  :alt="`img-${index}`"
                                  class="rounded"
                                />
                              </div> -->
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    center?.coordinator?.lname +
                                    " " +
                                    center?.coordinator?.fname +
                                    " " +
                                    center?.coordinator?.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  <span class="text-success fw-bold" style="color: #014421 !important;">
                                    {{ center?.coordinator?.email }}
                                  </span>
                                  <br />
                                  <span class="text-capitalize text-uppercase">
                                    <span class="text-danger fw-bold" style="color: #660000 !important;">
                                      {{ center?.coordinator?.phone }}
                                    </span>
                                    <span class="fw-bold" style="color: #333 !important;">
                                      | {{ center?.coordinator?.sex }}
                                    </span>
                                  </span>
                                </div>
                              </div>
                            </div>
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
                                    setCurrent(center);
                                    $bvModal.show('edit-train-center');
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Edit/View.</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="withDraw(center)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Witrhdraw Application.</span>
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
                :links="trainCenter.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <b-modal
      id="edit-train-center"
      size="xl"
      hide-footer
      title="Edit/View Training Center Information"
    >
      <Edit
        :my_modal="this.$bvModal"
        :current="current"
        @dcreate="getPaginateTrainCenter()"
      />
    </b-modal>
    <b-modal
      id="process-train-center"
      size="md"
      hide-footer
      title="Process Training Center Information"
    >
      <ProcessApplication
        :my_modal="this.$bvModal"
        :current="current"
        @dcreate="getPaginateTrainCenter()"
      />
    </b-modal>
  </div>
</template>
  <script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import ProcessApplication from "./Partials/ProcessApplication";
import Edit from "./Partials/Edit";
import toastr from "toastr";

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
    VueElementLoading,
    Edit,
    ProcessApplication,
  },
  data() {
    return {
      heading: "Skills Qualification",
      subheading: "Skills Qualification Overview",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      trainCenter: { data: [] },
      current: {},
      loading: false,
      trainCenterAnalytic: {},
      currentPg: false,
      filters: {
        status: "approve",
      },
    };
  },
  methods: {
    withDraw(d) {
      this.$swal({
        icon: "info",
        title: "You Are About To Withdraw This Application",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Withdraw!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          let data = {
            process_status: "withdrawn",
            id: d.id,
          };
          this.loading = true;
          axios
            .put("/ogsq/training_center/process-application/" + data.id, data)
            .then((res) => {
              this.loading = false;
              toastr.success("Application Withdrawn successfully.");
              eventBus.$emit("reload");

              this.getPaginateTrainCenter(this.filters);
            })
            .catch((err) => {
              this.loading = false;
              this.errors = err.response?.data?.errors || {};
            })
            .finally(() => {});
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getPaginateTrainCenter(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("ogsq.training_center.fetch_train_center");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.trainCenter = res.data.data;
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
          this.trainCenterAnalytic = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
    getNextPage(k) {
      this.getPaginateTrainCenter(this.filters, k);
      this.currentPg = k;
    },
  },
  computed: {},
  mounted() {
    this.getPaginateTrainCenter(this.filters);
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
      
      <style></style>
      