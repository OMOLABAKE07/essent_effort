<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Quick Transfer &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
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
                      @click="$bvModal.show('make-transfer')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Make Transfer</span>
                    </button>
                  </div>
                </b-dropdown>
          </div>
        </div>
        <b-popover :target="'subTchManager'"
                  :placement="'right'"
                  title="Quick Transfer"
                  triggers="hover focus"
                  :content="'Kindly, Transfer student from your school to another school with ease'">
        </b-popover>
        
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
              />
              <table class="table table-hover">
                  <thead>
                      <th>#</th>
                      <th>User Details</th>
                      <th>From</th>
                      <th>Class</th>
                      <th>Session</th>
                      <th>Status</th>
                      <!-- <th>Action</th> -->
                  </thead>
                  <tbody>
                       <tr v-for="(user, index) in quickTransfer.data" :key="index">
                          <td>{{ index+1 }} </td>
                          <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                    <img width="42" height="50" :src="user.user && user.user.image" alt="" class="rounded" />
                                    </div>
                                    <div class="widget-content-left">
                                    <div class="widget-heading">{{ user.user && (user.user.lname + ' ' + user.user.fname + ' ' + user.user.mname) }}</div>
                                    <div class="widget-subheading">
                                        {{user.user && user.user.sex }} {{user.user && user.user.religion}}
                                    </div>
                                    </div>
                                    <div class="widget-content-right">
                                    <div class="badge badge-danger">{{ user.user && user.user.userid }}</div>
                                    </div>
                                </div>
                            </div>
                          </td>
                          <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                    <img width="42" height="50" :src="user.from_school && user.from_school.school_logo" alt="" class="rounded" />
                                    </div>
                                    <div class="widget-content-left">
                                    <div class="widget-heading">{{ user.from_school && user.from_school.school_name }}</div>
                                    <div class="widget-subheading">
                                        {{ user.from_school && user.from_school.lga.lganame +' LGA'}}
                                    </div>
                                    <div class="widget-subheading">
                                        {{ user.from_school && user.from_school.school_type.type }} ({{user.from_school && user.from_school.school_category}})
                                    </div>
                                    </div>
                                    <div class="widget-content-right">
                                    <div class="badge badge-danger">{{user.from_school && user.from_school.school_code}}</div>
                                    </div>
                                </div>
                            </div>
                          </td>
                           <td>
                             {{user.name}}{{user.class_desc_name}}
                          </td>
                          <td>
                              {{user.session_term && user.session_term.session.session_name}}({{user.session_term && user.session_term.term.term_name}})
                          </td>
                          <td>
                              <span class="badge" :class="{'badge-info':user.status == 'pending', 'badge-danger' : user.status == 'declined', 'badge-success' : user.status == 'approved'}"  >
                                  {{user.status}}
                              </span>
                              </td>
                          <!-- <td>
                              <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                  <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                  >
                                  <span slot="button-content">
                                      <font-awesome-icon icon="th" />
                                  </span>
                                  <div v-if="user.status == 'pending'">
                                      <button
                                      tapproveTransferype="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="approveTransfer(user);"
                                      >
                                      <i
                                          class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                      ></i>
                                      <span>Approve Transfer</span>
                                      </button>
                                  </div>
                                  <div v-if="user.status == 'pending'">
                                      <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="declineTransfer(user);"
                                      >
                                      <i
                                          class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                      ></i>
                                      <span>Decline Transfer</span>
                                      </button>
                                  </div>
                                  </b-dropdown>
                              </div>
                          </td> -->

                      </tr>
                  </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
     <!-- Add student to  class -->
    <b-modal id="make-transfer" size="lg" hide-footer title="Make Transfer">
      <Transfer :my_modal="this.$bvModal" :school_id="$page.props.auth.school.id" @transfer-created="getQuickTransferHistory()" />
    </b-modal>
    <!-- END Add student to  class -->
  </div>
</template>

<script>
import Transfer from './Transfer';
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import VueElementLoading from "vue-element-loading";
export default {
    components : {
        Transfer,
         "font-awesome-icon": FontAwesomeIcon,
         VueElementLoading,
         toastr
    },
    data: () => ({
    heading: "QUICK OUTWARD STUDENT TRANSFER",
    subheading: "Transfer Student to other schools",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    quickTransfer: {data:[]},
    currentTab: 'tab1',
    my_modal: Object,
    
  }),
  methods: {
       getQuickTransferHistory(){
      this.loading = true;
        let url = this.route("quick_transfer.fromTransfers", {school_id : this.$page.props.auth.school.id });
        axios.get(url)
        .then(res => {
          this.quickTransfer = res.data.data
            this.loading = false;

        }).catch(err => {
            this.loading = false;
            toastr.error("Unable to create student");
        }).finally(() => {this.loading = false})
    },
    approveTransfer(data){
         this.$swal({
        icon: "warning",
        title: "Approve Transfer",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
        }).then((result) => {
          if (result.value) {
            this.loading = true;
                let url = this.route("quick_transfer.approveTransfer", {id : data.id });
                 axios.post(url)
                    .then(res => {
                        this.loading = false;
                        toastr.success("Transfer Updated Successfully");
                        this.getQuickTransferHistory()
                    }).catch(err => {
                        this.loading = false;
                        toastr.error("Unable to create student");
                    }).finally(() => {this.loading = false})
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
              this.loading = false;
            }
          });
    },

    declineTransfer(data){
         this.$swal({
        icon: "warning",
        title: "Decline Transfer",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
        }).then((result) => {
          if (result.value) {
            this.loading = true;
                let url = this.route("quick_transfer.declineTransfer", {id : data.id });
                 axios.post(url)
                    .then(res => {
                        this.loading = false;
                        this.getQuickTransferHistory()
                        toastr.success("Transfer Record deleted Successfully");
                    }).catch(err => {
                        this.loading = false;
                        toastr.error("Unable to create student");
                    }).finally(() => {this.loading = false})
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
              this.loading = false;
            }
          });
    }
  },
  mounted() {
      this. getQuickTransferHistory()
  },
}
</script>

<style>

</style>