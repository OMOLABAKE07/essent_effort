<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Payment Revenue Setup &nbsp;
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
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <div class="text-right my-3">
                <button
                  class="btn btn-primary"
                  @click="
                    clearCurrent();
                    $bvModal.show('create-revenue');
                  "
                >
                  Add Revenue Head
                </button>
              </div>
              <table class="table table-bordered table-striped">
                <thead>
                  <th>S/N</th>
                  <th>Revenue Name</th>
                  <th>Revenue Code</th>
                  <th>Payment Gateway</th>
                  <!-- <th>Platform Type</th> -->
                  <th>Action</th>
                </thead>
                <tbody>
                  <tr v-for="(revenue, i) in revenues" :key="i">
                    <td>{{ i + 1 }}</td>
                    <td>{{ revenue.revenue_name }}</td>
                    <td>{{ revenue.revenue_code }}</td>
                    <td>{{ revenue.gateway && revenue.gateway.name }}</td>
                    <!-- <td>{{ revenue.platform_type }}</td> -->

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
                                getCurrent(revenue);
                                $bvModal.show('create-revenue');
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
          id="create-revenue"
          size="md"
          hide-footer
          title="Payment Revenue"
        >
          <create-revenue
            :my_modal="this.$bvModal"
            :data="current"
            @revenue-created="getAllRevenues()"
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
import CreateRevenue from "./Partials/CreateRevenue";

library.add(faTh);

export default {
  components: {
    // Main,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    "create-revenue": CreateRevenue,
  },
  //   layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Revenue Setup",
    subheading: "Set up Payment Gateways",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    current: {},
    revenues: {},
    my_modal: Object,
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    clearCurrent() {
      this.current = {};
    },
    getAllRevenues() {
      this.loading = true;
      let url = this.route("revenue_manager.setup.revenue.get");

      axios
        .get(url, this.form)
        .then((res) => {
          this.loading = false;
          this.revenues = res.data;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to create Revenue");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAnalytics() {},
    getCurrent(data) {
      this.current = data;
    },
  },
  mounted() {
    this.getAllRevenues();
  },
};
</script>
<style scoped>
</style>
