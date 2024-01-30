<template>
  <div>
    <!-- <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title> -->
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Gateway Setup &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        </div>
        <b-popover :target="'subTchManager'"
                  :placement="'right'"
                  title="Allocate Position"
                  triggers="hover focus"
                  :content="'Kindly assign teacher to their respective subject e.g PRY ENGLISH STUDIES - Ajalekoko M then click on save all.'">
        </b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="text-right my-3">
                    <button class="btn btn-primary" @click="clearCurrent(); $bvModal.show('create-gateway')">Add gateway</button>
                </div>
              <table class="table table-bordered table-striped">
                <thead>
                    <th>S/N</th>
                    <th>Gatway Name</th>
                    <th>Public Key</th>
                    <th>Private Key</th>
                    <th>Merchant</th>
                    <th>Enc_type</th>
                </thead>
                <tbody>
                    <tr v-for="(gateway, i) in gateways" :key="i">
                        <td>{{i+1}}</td>
                        <td>{{gateway.name}}</td>
                        <td>{{gateway.public_key}}</td>
                        <td>{{gateway.private_key}}</td>
                        <td>{{gateway.merchant_id}}</td>
                        <td>{{gateway.enc_type}}</td>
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
                                    getCurrent(gateway);
                                    $bvModal.show('create-gateway')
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
        <b-modal id="create-gateway" size="md" hide-footer title="Payment Gateway">
            <create-gateway :my_modal="this.$bvModal" :data="current" @gateway-created="getAllGateways()" />
        </b-modal>

      </div>
    </div>
  </div>
</template>

<script>
// import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import CreateGateway from './Partials/CreateGateway'


library.add(faTh);

export default {
  components: {
    // Main,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    'create-gateway' : CreateGateway,

  },
//   layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Gateway Setup",
    subheading: "Set up Payment Gateways",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    current : {},
    gateways : {},
    my_modal: Object,
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    clearCurrent() {
      this.current = {};
    },
    getAllGateways(){
        this.loading = true;
        let url = this.route("revenue_manager.setup.gateway.get");

        axios.get(url, this.form)
        .then(res => {
            this.loading = false;
            this.gateways = res.data;

        }).catch(err => {
            this.loading = false;
            toastr.error("Unable to create student");
        }).finally(() => {this.loading = false})
    },
    getCurrent(data){
        this.current = data
    }

  },
  mounted() {
    this.getAllGateways();
  },
};
</script>
<style scoped>
</style>
