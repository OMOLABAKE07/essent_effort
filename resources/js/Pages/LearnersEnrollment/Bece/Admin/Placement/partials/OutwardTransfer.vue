<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          BECE Placement &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
           <div class="btn-actions-pane-right actions-icon-btn">
                  <div class="col-md-12 my-4">
                    Total Student : <strong>80</strong> &nbsp; &nbsp;
                    Total Placed : <strong>20</strong>  &nbsp; &nbsp;
                    Total Left : <strong>60</strong> &nbsp; &nbsp;
                  </div>
              </div>
        </div>
        <b-popover :target="'subTchManager'"
                  :placement="'right'"
                  title="Bece Placement"
                  triggers="hover focus"
                  :content="'Kindly, make your Bece student placement from your school to another combined or senior school with ease'">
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
                      <th>Transfer To</th>
                      <th>Class</th>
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
                                    <img width="42" height="50" :src="user.placed_school && user.placed_school.school_logo" alt="" class="rounded" />
                                    </div>
                                    <div class="widget-content-left">
                                    <div class="widget-heading">{{ user.placed_school && user.placed_school.school_name }}</div>
                                    <div class="widget-subheading">
                                        {{ user.placed_school && user.placed_school.lga.lganame +' LGA'}}
                                    </div>
                                    <div class="widget-subheading">
                                        {{ user.placed_school && user.placed_school.school_type.type }} ({{user.placed_school && user.placed_school.school_category}})
                                    </div>
                                    </div>
                                    <div class="widget-content-right">
                                    <div class="badge badge-danger">{{user.placed_school && user.placed_school.school_code}}</div>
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
                              <span class="badge" :class="{'badge-success':user.status == 'approved', 'badge-info' : user.status == 'pending', 'badge-danger' : user.status == 'declined'}"  >
                                  {{user.status}}
                              </span>
                              </td>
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
                                      @click="getCurrent(user.bece.user, user.admission, user.bece_id); $bvModal.show('make-transfer')"
                                      >
                                      <i
                                          class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                      ></i>
                                      <span>Place Student</span>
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
    <b-modal id="make-transfer" size="lg" hide-footer title="Place Student To School">
      <Transfer :my_modal="this.$bvModal" :school_id="$page.props.auth.school.id" :admission="admission"  :user="user" @transfer-created="getPlacementHistory()" />
    </b-modal>
    <!-- END Add student to  class -->
  </div>
</template>

<script>
import Transfer from './Transfer';
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
export default {
    components : {
        Transfer,
        toastr,
         "font-awesome-icon": FontAwesomeIcon,
         VueElementLoading,
    },
    data: () => ({
    heading: "QUICK OUTWARD STUDENT TRANSFER",
    subheading: "Transfer Student to other schools",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    placements: {data:[]},
    user: {},
    form: {},
    admission: {},
    admission_id: "",
    bece_admissions: {},
    currentTab: 'tab1',
    my_modal: Object,
    
  }),
  methods: {
    getPlacementHistory(){
      this.loading = true;
        let url = this.route("learners_enrollment.bece.admin.placement.from_placed", {school_id : this.$page.props.auth.school.id });
        axios.post(url, this.form)
        .then(res => {
          this.placements = res.data.data
            this.loading = false;

        }).catch(err => {
            this.loading = false;
            toastr.error("Unable to create student");
        }).finally(() => {this.loading = false})
    },
    deleteTransfer(data){
        this.loading = true;

        this.$swal({
        icon: "warning",
        title: "Delete Transfer",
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
                let url = this.route("quick_transfer.delete", {id : data.id });
                 axios.get(url)
                    .then(res => {
                        this.loading = false;
                        toastr.success("Transfer Record deleted Successfully");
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

    getCurrent(user, admission, bece_id){
      this.user = user
      this.user.bece_id = bece_id
      this.admission = admission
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