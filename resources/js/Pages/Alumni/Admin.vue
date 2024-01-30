<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <!-- <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total</span>
                  <span class="widget-numbers text-dark">{{analytics.total}}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total paid</span>
                  <span class="widget-numbers text-dark">{{analytics.total_paid}}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total completed</span>
                  <span class="widget-numbers text-dark">{{analytics.total_completed}}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition> -->
    <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Alumni
              </div>
              <!-- <div class="btn-actions-pane-right actions-icon-btn">
                  <a
                  v-if="filter.sch"
                      tabindex="0"
                      class="btn btn-primary"
                     :href="'/ce_applicant_list/'+filter.sch"
                    >
                      <i class="fa fa-print"> </i>
                      <span> Print List</span>
                    </a>
              </div> -->
                
            </div>
            <div class="card-body">
              <!-- <div class="row mb-3">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Has paid</span>
                    </div>
                    <select
                    class="form-control custom-select"
                    v-model="filter.is_paid"
                    @change="
                       getalumni();
                    "
                  >
                    <option value="">-- choose one --</option>
                    <option
                      value="yes"
                    >
                     Yes
                    </option>
                      <option
                      value="no"
                    >
                     No
                    </option>
                  </select>
                  </div>
                </div>
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Has completed</span>
                    </div>
                     <select
                        class="form-control custom-select"
                        v-model="filter.is_completed"
                        @change="
                        getalumni();
                        "
                    >
                        <option value="">-- choose one --</option>
                        <option
                        value="yes"
                        >
                        Yes
                        </option>
                        <option
                        value="no"
                        >
                        No
                        </option>
                  </select>
                  </div>
                </div>
                 <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Form Submit status</span>
                    </div>
                     <select
                        class="form-control custom-select"
                        v-model="filter.form_submit_status"
                        @change="
                        getalumni();
                        "
                    >
                        <option value="">-- choose one --</option>
                        <option
                        value="pending"
                        >
                        Pending
                        </option>
                        <option
                        value="completed"
                        >
                        Completed
                        </option>
                  </select>
                  </div>
                </div>
              </div> -->
              <div class="scroll-area-lg">
                <table class="table-responsive-sm table table-sm table-striped table-bordered table-hover" v-if="alumni.data.length">
                  <thead>
                    <tr>
                        <th style="width:1%">#</th>
                        <th style="width:40%">User Info.</th>
                        <th style="width:10%">LGA</th>
                        <th>School</th>
                        <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(al,i) in alumni.data" :key="i">
                      <td>{{i + 1}}</td>
                      <td>
                        <div class="widget-content p-0">
                        <div class="widget-content-wrapper">
                          <div class="widget-content-left mr-3">
                            <!-- <img width="42" height="50" :src="stu.image" alt="" class="rounded" /> -->
                          </div>
                          <div class="widget-content-left">
                            <div class="widget-heading">{{ al.lname + ' ' + al.fname + ' ' + al.mname }}</div>
                            <div class="widget-subheading">
                              {{al.gender }}
                            </div>
                          </div>
                          <div class="widget-content-right">
                            <!-- <div class="badge badge-danger">{{ al.applicant_number != null ? al.applicant_number : 'app no' }}</div> -->
                          </div>
                          
                        </div>
                        </div>
                        <div class="px-3">
                          <span>{{al.email}}</span>
                        </div>
                      </td>
                      <td>
                        {{al.lgas.state.stname + ' ' + al.lgas.lganame}}
                      </td>
                      <td>
                        <b>Pry</b>
                        <div class="widget-content p-0 mb-1" >
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="al.primary_school && al.primary_school.school_logo"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ al.primary_school && al.primary_school.school_name }}
                              </div>
                              <div class="widget-subheading">
                                {{ al.primary_school &&  al.primary_school.lga.state.stname + ' - ' + al.primary_school && al.primary_school.lga.lganame }}
                              </div>
                              <div class="widget-subheading">
                                {{ al.primary_school && al.primary_school.school_type.type }} ({{al.primary_school && al.primary_school.school_category}})
                              </div>
                               <div class="widget-subheading">
                                <b>From</b> : {{ al.pry_sch_from }} <b>To :</b> {{' ' + al.pry_sch_to}}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ al.primary_school && al.primary_school.school_code }}
                              </div>
                              <div class="widget-content-left" v-if="al.primary_school && al.primary_school.longitude && al.primary_school.latitude">
                                <inertia-link :href="'/location/'+al.primary_school.id">
                                    <span class="fa fa-map-marker fa-2x" title="View Location Google Map"></span>
                                </inertia-link>
                              </div>
                            </div>
                          </div>
                        </div>
                        <b>Sec</b>
                         <div class="widget-content p-0 " >
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="al.secondary_school && al.secondary_school.school_logo"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ al.secondary_school && al.secondary_school.school_name }}
                              </div>
                              <div class="widget-subheading">
                                {{ al.secondary_school && al.secondary_school.lga.state.stname + ' - ' + al.secondary_school && al.secondary_school.lga.lganame }}
                              </div>
                              <div class="widget-subheading">
                                {{ al.secondary_school && al.secondary_school.school_type.type }} ({{al.secondary_school && al.secondary_school.school_category}})
                              </div>
                               <div class="widget-subheading">
                                <b>From</b> : {{ al.pry_sch_from }} <b>To :</b> {{' ' + al.pry_sch_to}}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ al.secondary_school && al.secondary_school.school_code }}
                              </div>
                              <div class="widget-content-left" v-if="al.secondary_school && al.secondary_school.longitude && al.secondary_school.latitude">
                                <inertia-link :href="'/location/'+al.secondary_school.id">
                                    <span class="fa fa-map-marker fa-2x" title="View Location Google Map"></span>
                                </inertia-link>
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
                                <inertia-link :href="profileLink(al.id)"  tabindex="0"  class="dropdown-item"> <i class="dropdown-icon lnr-inbox"></i> View form </inertia-link>
                              </div>
                              
                            </b-dropdown>
                          </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <div class="alert alert-info text-center" v-else>
                    <h3>No record found</h3>
                </div>
                <div class="card-footer border-0">
                 <pagination :links="alumni.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <!-- <b-modal id="create-card" size="lg" hide-footer title="Create Admission">
      <create :my_modal="this.$bvModal" :sessions="sessions" />
    </b-modal> -->
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <!-- <b-modal id="edit-session" size="lg" hide-footer title="Edit Session">
      <edit :my_modal="this.$bvModal" :sessions="sessions" :current_sess="current_session"  />
    </b-modal>
     <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Applicant School."
    >
      <ChangeSchool :my_modal="this.$bvModal"  :applicant_id ="current_applicant_id" :id="current_id" @schoolChanged = "schoolChanged" />
    </b-modal> -->
    <!-- END create Application modal -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import VueElementLoading from "vue-element-loading";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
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
import Pagination from "@/Layout/Components/Pagination";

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
    VueElementLoading
  },
  data () {
   return {
       heading: "Alumni",
        subheading: ".",
        icon: "pe-7s-plane icon-gradient bg-tempting-azure",
        current_session: null,
        loading : false,
        alumni: {data:[]},
        filter: {},
        analytics:{},
    } 
  },
  methods : {
    getalumni(url = false) {
      this.loading = true;
      let uri = url ? url : route("alumni.admin.paginated_alumni");
      axios
        .post(uri, {filter: this.filter})
        .then((res) => {
          this.alumni = res.data.data;
        //   this.analytics = res.data[1][0];
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k){
      this.getalumni(k)
    },
    profileLink(id) {
      let profile_link = this.route('alumni.form', {id: id})
      return profile_link
    },
    // getSchools(lga_id) {
    //   this.loading = true;
    //   let uri = "admissions/schools/"+lga_id;
    //   axios
    //     .get(uri)
    //     .then((res) => {
    //       this.schools = res.data;
    //     })
    //     .catch((err) => {
    //       console.log(err)
    //     })
    //     .finally(() => {
    //       this.loading = false;
    //     });
    // },
    // getCurrentData (form_number, id){
    //   this.current_applicant_id = form_number
    //   this.current_id = id
    //   console.log(this.current_id)
    // },
    // schoolChanged (){
    //     this.getalumni(this.filter.sch)
    // },
   
    // setCurrentSession(sess) {
    //   this.current_session = sess;
    // },

  },
  
  mounted() {
    //this.filter.lga = this.lgas[0].id
    this.getalumni();

  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style>
</style>
