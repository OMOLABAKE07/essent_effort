<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Admission
              </div>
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
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-card')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add New Admission</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input type="text" v-model="search" class="form-control" />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <table
                  class="table table-sm table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th>Admission Name</th>
                      <th>Application Type</th>
                      <th>Session</th>
                      <th>Exam Date & Time</th>
                      <th>Apply status</th>
                      <th>Process Status</th>
                      <th>Result Uploaded?</th>
                      <th>Min. Pass Mark</th>
                      <th>Total Applicable Schools</th>
                      <th>Payments</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(adm, index) in filteredAdmissions"
                      :key="adm.id"
                    >
                      <td>{{ index + 1 }}</td>
                      <td>{{ adm.admission_name }}</td>
                      <td>{{ adm.apptype.apptype_name }}</td>
                      <td>{{ adm.session.session_name }}</td>
                      <td>
                        {{
                          adm.exam_date_and_time
                            | moment("dddd Do MMMM, YYYY; hh:mma")
                        }}
                      </td>

                      <td>
                        <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{
                            'badge-success': adm.apply_status == 'active',
                            'badge-danger': adm.apply_status == 'inactive',
                          }"
                        >
                          {{ adm.apply_status }}
                        </div>
                      </td>
                      <td>
                        <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{
                            'badge-success': adm.status == 'active',
                            'badge-danger': adm.status == 'inactive',
                          }"
                        >
                          {{ adm.status }}
                        </div>
                      </td>
                      <td>
                        <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{
                            'badge-success': adm.is_result_uploaded == 'yes',
                            'badge-danger': adm.is_result_uploaded == 'no',
                          }"
                        >
                          {{ adm.is_result_uploaded }}
                        </div>
                      </td>
                      <td>{{ adm.cut_off }}</td>
                      <td>{{ adm.admission_school_cutoff_count }}</td>
                      <td>
                        <table
                          class="table table-boderless"
                          v-if="
                            adm.admission_payments &&
                            adm.admission_payments.length
                          "
                        >
                          <tbody>
                            <tr
                              v-for="(sch, i) in adm.admission_payments"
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
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrentSession(adm);
                                  $bvModal.show('edit-session');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                ></i>
                                <span>Edit Admission</span>
                              </button>
                              <!-- <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      setCurrentSession(adm);
                                      $bvModal.show('applicable-schools');
                                    "
                                  >
                                    <i
                                      class="
                                        pe-7s-note
                                        icon-gradient
                                        bg-happy-itmeo
                                        mr-2
                                      "
                                    ></i>
                                    <span>Manage Schools</span>
                                  </button> -->
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrentSession(adm);
                                  $bvModal.show('manage-payments');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                ></i>
                                <span>Manage Payments</span>
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="adm.is_result_uploaded == 'no'"
                                @click="activateResult(adm, 'yes')"
                              >
                                <i
                                  class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Enable Result Upload</span>
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="adm.is_result_uploaded == 'yes'"
                                @click="activateResult(adm, 'no')"
                              >
                                <i
                                  class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Disable Result Upload</span>
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrentSession(adm);
                                  $bvModal.show('applicable-schools');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                ></i>
                                <span>Manage Schools</span>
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
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal id="create-card" size="md" hide-footer title="Create Admission">
      <create :my_modal="this.$bvModal" :sessions="sessions" />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="edit-session" size="md" hide-footer title="Edit Admission">
      <edit
        :my_modal="this.$bvModal"
        :sessions="sessions"
        :current_sess="current_session"
      />
    </b-modal>
    <!-- END create Application modal -->
    <b-modal
      id="manage-payments"
      size="md"
      hide-footer
      title="Manage Admission payments"
    >
      <Payment
        :admission="current_session"
        @admission-updated="getAllPaginatedAdmission(filters)"
        :my_modal="this.$bvModal"
      />
    </b-modal>
    <!-- END create Application modal -->

    <b-modal
      id="applicable-schools"
      size="xl"
      hide-footer
      title="Applicable Schools"
    >
      <ManageApplicableSchool
        :apptypeid="current"
        :admission_id="current_session && current_session.id"
      />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import create from "./partials/Create";
import edit from "./partials/Edit";
import ManageApplicableSchool from "./ApplicableSchool/Index.vue";
import VueElementLoading from "vue-element-loading";
import Payment from "./partials/Payments.vue";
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
import toastr from "toastr";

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
    create,
    edit,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    ManageApplicableSchool,
    Payment,
  },
  data() {
    return {
      heading: "Admissions setup",
      subheading: ".",
      loading: false,
      icon: "pe-7s-plane icon-gradient bg-tempting-azure",
      current_session: null,
      current:null,
      sessions: { data: [] },
      admissions: { data: [] },
      search: "",
      admission_type: [
        "Transfer Within State",
        "Transfer From Other State",
        "Relocation Admission",
        "Placement",
      ],
    };
  },
  props: {
    data: [],
  },
  methods: {
    // method to get all sessions
    getAllSessions(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("core.structure.calendar.session.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    activateResult(session, is_result_uploaded) {
      var data = {
        admission: session,
        is_result_uploaded,
      };
      var swalStat = is_result_uploaded == "yes" ? "Activate" : "Deactivate";
      this.$swal({
        icon: "info",
        title:
          "Do you want to " +
          swalStat +
          " Result For " +
          session.admission_name +
          "?",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.loading = true;
          let uri = route("admission.toggleResult");
          axios
            .post(uri, data)
            .then((res) => {
              this.$inertia.visit("/admission/setup");
              toastr.success("Result " + swalStat);
            })
            .catch((err) => {})
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    // method to get the next page of items
    getNextPage(k) {
      this.getAllSessions(this.filter, k);
    },
    setCurrentSession(sess) {
      this.current_session = sess;
      this.current = sess
    },
  },
  computed: {
    filteredAdmissions: function () {
      return this.data.filter((admission) => {
        return admission.admission_name.match(this.search);
      });
    },
  },
  mounted() {
    this.getAllSessions();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
</style>
