<template>
  <div>
    <!-- <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title> -->
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Payment Name &nbsp;
          <b-badge href="#" variant="info" id="subTchManager" pill
            ><i class="fa fa-question" aria-hidden="true"></i
          ></b-badge>
        </div>
        <b-popover
          :target="'subTchManager'"
          :placement="'right'"
          title="Allocate Position"
          triggers="hover focus"
          :content="'Kindly assign teacher to their respective subject e.g PRY ENGLISH STUDIES - Ajalekoko M then click on save all.'"
        >
        </b-popover>
        <div class="row">
          <div class="col-md-4"></div>
          <div class="col-md-3"></div>
          <div class="col-md-4"></div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
              <div class="card mb-3 widget-chart widget-chart2 text-left">
                <div class="widget-chart-content">
                  <div class="widget-chart-flex">
                    <div class="widget-title text-center">
                      <span class="text-primary">Total</span>
                      <span class="widget-numbers text-dark">{{
                        payment_analytics.all_record
                      }}</span>
                    </div>
                    <div
                      class="widget-subtitle opacity-7 pl-3"
                      style="border-left: 1px solid black"
                    >
                      <span
                        >Active -
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                          >{{ payment_analytics.active_payment_name }}</span
                        ></span
                      ><br />
                      <span
                        >Inactive
                        <span
                          class="ml-3 text-right text-danger"
                          style="font-weight: 500; font-size: 12px"
                          >{{ payment_analytics.inactive_payment_name }}</span
                        ></span
                      >
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="text-right my-3">
                <button
                  class="btn btn-primary"
                  @click="
                    clearCurrent();
                    $bvModal.show('create-payment-name');
                  "
                >
                  Add Payment Name
                </button>
              </div>
            </div>
          </div>
          <div class="row justify-content-center">
            <div class="col-md-12">
              <table class="table table-bordered table-striped">
                <thead>
                  <th>S/N</th>
                  <th>Name</th>
                  <th>Code</th>
                  <th>Status</th>
                  <!-- <th>Platform Type</th> -->
                  <th width="10%">Action</th>
                </thead>
                <tbody>
                  <tr v-for="(pname, i) in payment_names" :key="i">
                    <td>{{ i + 1 }}</td>
                    <td>{{ pname.name }}</td>
                    <td>{{ pname.code }}</td>
                    <td
                      class="badge badge-pill"
                      :class="{
                        'badge-success': pname.status == 'active',
                        'badge-danger': pname.status == 'inactive',
                      }"
                    >
                      {{ pname.status }}
                    </td>
                    <!-- <td>{{ pname.platform_type }}</td> -->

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
                                getCurrent(pname);
                                $bvModal.show('create-payment-name');
                              "
                            >
                              <i class="dropdown-icon lnr-inbox"></i>
                              <span>Edit Info</span>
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
        <div class="card-footer"></div>
        <!-- create Application modal -->
        <b-modal
          id="create-payment-name"
          size="md"
          hide-footer
          title="Payment Name"
        >
          <create-payment-name
            :my_modal="this.$bvModal"
            :data="current"
            @payment-name-created="getAllPaymentName()"
          />
        </b-modal>
      </div>
    </div>
  </div>
</template>

<script>
// import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import CreatePaymentName from "./Partials/CreatePaymentName";

library.add(faTh);

export default {
  components: {
    // Main,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    "create-payment-name": CreatePaymentName,
  },
  //   layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Payment Name Setup",
    subheading: "Set up Payment Name",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    current: {},
    payment_names: {},
    filters: {},
    payment_analytics: {},
    my_modal: Object,
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    clearCurrent() {
      this.current = {};
    },
    getAllPaymentName() {
      this.loading = true;
      let url = this.route("revenue_manager.setup.payment_name.get");

      axios
        .get(url, this.form)
        .then((res) => {
          this.loading = false;
          this.payment_names = res.data;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to create Revenue");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllPaymentNameAnalytics(filters = null) {
      this.loading = true;
      axios
        .post(this.route("revenue_manager.setup.payment_name.analytics"), {
          filters: filters,
        })
        .then((res) => {
          this.loading = false;
          this.payment_analytics = res.data.data[0];
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to create Revenue");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getCurrent(data) {
      this.current = data;
    },
  },
  mounted() {
    this.getAllPaymentName();
    this.getAllPaymentNameAnalytics();
  },
};
</script>
<style scoped>
</style>
