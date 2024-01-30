<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Payment Revenue Setup &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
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
                    <button class="btn btn-primary" @click="clearCurrent(); $bvModal.show('create-schedule')">Add Payment Schedule</button>
                </div>
              <table class="table table-bordered table-striped">
                <thead>
                    <th>S/N</th>
                    <th>Payment Name</th>
                    <th>Session</th>
                    <th>Revenue Name</th>
                    <th>Revenue Code</th>
                    <th>Payment Gateway</th>
                    <th>Amount</th>
                    <th>Action</th>

                </thead>
                <tbody>
                    <tr v-for="(schedule, i) in schedules" :key="i">
                        <td>{{i+1}}</td>
                        <td>{{schedule.payment_name.name}}</td>
                        <td>{{schedule.session.session_name}}</td>
                        <td>{{schedule.payment_revenue.revenue_name}}</td>
                        <td>{{schedule.payment_revenue.revenue_code}}</td>
                        <td>{{ schedule.payment_gateway.name }}</td>
                        <td>{{schedule.amount}}</td>
                        <!-- <td>{{revenue.gateway && revenue.gateway.name}}</td> -->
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
                                    getCurrent(schedule);
                                    $bvModal.show('create-schedule')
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
        <b-modal id="create-schedule" size="md" hide-footer title="Payment Schedule">
            <create-schedule :my_modal="this.$bvModal" :data="current" @create-schedule="getAllSchedule()" />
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
import CreateSchedule from './Partials/CreateSchedule'


library.add(faTh);

export default {
  components: {
    // Main,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    'create-schedule' : CreateSchedule,

  },
//   layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Payment Schedule Setup",
    subheading: "Set up Payment Gateways",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    current : {},
    schedules : {},
    my_modal: Object,
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    clearCurrent() {
      this.current = {};
    },
    getAllSchedule(){
        this.loading = true;
        let url = this.route("revenue_manager.setup.payment_schedule.get");

        axios.get(url, this.form)
        .then(res => {
            this.loading = false;
            this.schedules = res.data;


        }).catch(err => {
            this.loading = false;
            toastr.error("Unable to create Revenue");
        }).finally(() => {this.loading = false})
    },
    getAnalytics(){

    },
    getCurrent(data){
        this.current = data
    }

  },
  mounted() {
    this.getAllSchedule();
  },
};
</script>
<style scoped>
</style>
