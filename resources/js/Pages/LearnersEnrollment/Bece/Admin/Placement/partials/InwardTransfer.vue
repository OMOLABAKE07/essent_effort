<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Bece Placement &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        </div>
        <b-popover :target="'subTchManager'"
                  :placement="'right'"
                   title="Bece Placement"
                  triggers="hover focus"
                  :content="'Kindly, make your Bece student placement to a class in your school with ease'">
        </b-popover>

         
        
        <div class="card-body">
          <div class="row">
              <div class="col-md-4 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Admissions</span>
                  </div>
                    <select class="form-control custom" v-model="form.admission_id" @change="getPlacementHistory()">
                      <option value="">--select admission--</option>
                      <option  v-for="(adm, i) in bece_admissions" :key="i" :value="adm.id">{{adm.session.session_name+'|'+adm.admission_name}}</option>
                    </select>
                </div>
              </div>
              <div class="col-md-4 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Is Placed?</span>
                  </div>
                    <select class="form-control custom" v-model="form.is_placed" @change="getPlacementHistory()">
                      <option value="">--Is Placed?--</option>
                      <option value="approved">Approved</option>
                      <option value="pending">Pending</option>
                     
                    </select>
                </div>
              </div>
              <div class="col-md-4 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Search</span>
                  </div>
                    <input type="text" class="form-control" required v-model="form.search" placeholder="Search by Learner_id" />
                  <div class="input-group-append">
          
                      <button type="submit" class="btn btn-primary btn-sm" @click="getPlacementHistory()">search</button>

                  </div>
                </div>
              </div>
          </div>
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
                      <th>Placed From</th>
                      <th>Class Placed</th>
                      <th>Session</th>
                      <th>Status</th>
                      <th>Action</th>
                  </thead>
                  <tbody>
                       <tr v-for="(user, index) in placements.data" :key="index">
                          <td>{{ index+1 }} </td>
                          <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                    <img width="42" height="50" :src="user.bece && user.bece.user.image" alt="" class="rounded" />
                                    </div>
                                    <div class="widget-content-left">
                                    <div class="widget-heading">{{ user.bece && (user.bece.user.lname + ' ' + user.bece.user.fname + ' ' + user.bece.user.mname) }}</div>
                                    <div class="widget-subheading">
                                        {{user.bece && user.bece.user.sex }} {{user.bece && user.bece.user.religion}}
                                    </div>
                                    </div>
                                    <div class="widget-content-right">
                                    <div class="badge badge-danger">{{ user.bece && user.bece.user.userid }}</div>
                                    </div>
                                </div>
                            </div>
                          </td>
                          <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                    <img width="42" height="50" :src="user.previous_school && user.previous_school.school_logo" alt="" class="rounded" />
                                    </div>
                                    <div class="widget-content-left">
                                    <div class="widget-heading">{{ user.previous_school && user.previous_school.school_name }}</div>
                                    <div class="widget-subheading">
                                        {{ user.previous_school && user.previous_school.lga.lganame +' LGA'}}
                                    </div>
                                    <div class="widget-subheading">
                                        {{ user.previous_school && user.previous_school.school_type.type }} ({{user.previous_school && user.previous_school.school_category}})
                                    </div>
                                    </div>
                                    <div class="widget-content-right">
                                    <div class="badge badge-danger">{{user.previous_school && user.previous_school.school_code}}</div>
                                    </div>
                                </div>
                            </div>
                          </td>
                           <td>
                             {{user.name}}{{user.class_desc_name}}
                          </td>
                          <td>
                               {{user.admission && user.admission.session.session_name}}
                          </td>
                          <td>
                              <span class="badge" :class="{'badge-info':user.status == 'pending', 'badge-danger' : user.status == 'declined', 'badge-success' : user.status == 'approved'}"  >
                                  {{user.status}}
                              </span>
                          </td>
                          <td>
                             <td>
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
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="getCurrent(user); $bvModal.show('make-transfer')"
                                      >
                                      <i
                                          class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                      ></i>
                                      <span>Place Student to Class</span>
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
      </div>
    </div>
     <!-- Add student to  class -->
    <b-modal id="make-transfer" size="lg" hide-footer title="Place Student to Class">
      <Transfer :my_modal="this.$bvModal" :school_id="$page.props.auth.school.id" :admission="admission"  :user="user" @transfer-created="getPlacementHistory()" />
    </b-modal>
    <!-- END Add student to  class -->
  </div>
</template>

<script>
import Transfer from './Transfer2';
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
    placements: {data:[]},
    currentTab: 'tab1',
    my_modal: Object,
    user: {},
    form: {},
    admission: {},
    admission_id: "",
    bece_admissions: {},
    
  }),
  methods: {
    getPlacementHistory(id=null){
      this.loading = true;
        let url = this.route("learners_enrollment.bece.admin.placement.placed_to", {school_id : this.$page.props.auth.school.id , admission_id : id});
        axios.post(url, this.form)
        .then(res => {
          this.placements = res.data.data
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
                        this.getPlacementHistory()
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
                        this.getPlacementHistory()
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
    },

    getCurrent(user){
      this.user = user
      this.admission = user.admission
    },
     getActiveBeceAdmission(){
          this.BeceStudentloading = true;
          axios.get(route('admission.getOpenedAdmissions', {id : 2}))
              .then((res) => {
                this.admissions = res.data;
                
                this.BeceStudentloading = false;
              })
              .catch((err) => {
                // this.$swal("Error", "Network Issue.Pls try again ", "error");
              })
              .finally(() => { this.BeceStudentloading = false; })
        },
   getActiveAdmissions(){
      let url = this.route('admission.getBeceAdmissions');
        axios.get(url)
        .then((res) => {
            this.bece_admissions = res.data
        })
    },
  },
  mounted() {
     this.details = this.user
      this. getPlacementHistory()
      this.getActiveBeceAdmission();
        this.getActiveAdmissions();
  },
}
</script>

<style>

</style>