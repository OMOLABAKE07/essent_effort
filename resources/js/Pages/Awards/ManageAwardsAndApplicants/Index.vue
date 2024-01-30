<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
    </transition>

    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-body">
              <div class="row">
                <div class="col-md-4">    
                  <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div>
                      <div class="widget-chart-content">
                        <div class="widget-chart-flex">
                          <div style="border-right: 1px solid black;" class="mr-3 pr-3">
                            <div class="widget-title">
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Best Sch. -
                              </span> 
                              <span class="text-danger" style="font-size:16px"> {{best_sch_applicants}} </span> 
                              <br>
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Treated -
                              </span>
                              <span class="text-danger" style="font-size:16px"> {{best_sch_treated}} </span> 

                              <br>
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Untreated -
                              </span>
                              <span class="text-danger" style="font-size:16px"> {{best_sch_untreated}} </span>
                              <br>
                              <span class="text-primary"
                              style="font-size:16px; visibility: hidden;"
                              > 
                              Nothing Here
                              </span>
                              <span class="text-danger" style="font-size:16px; visibility: hidden;"> {{best_sch_untreated}} </span>


                            </div>
                          </div>
                          <div>
                            <span class="text-primary" style="font-size:16px"> Pry. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{sch_primary}} </span> 

                            <br>
                            <span class="text-primary" style="font-size:16px"> Jnr. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{sch_junior}} </span> 
                            <br>
                            <span class="text-primary" style="font-size:16px"> Snr. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{sch_senior}} </span> 
                            <br>
                            <span class="text-primary" style="font-size:16px"> Combined -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{sch_combined}} </span> 
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">    
                  <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div>
                      <div class="widget-chart-content">
                        <div class="widget-chart-flex">
                          <div style="border-right: 1px solid black;" class="mr-3 pr-3">
                            <div class="widget-title">
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Best Admin. -
                              </span> 
                              <span class="text-danger" style="font-size:16px"> {{best_admin_applicants}} </span> 
                              
                              <br>
                              
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Treated -
                              </span>
                              <span class="text-danger" style="font-size:16px"> {{best_admin_treated}} </span> 
                              <br>
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Untreated -
                              </span>
                              <span class="text-danger" style="font-size:16px"> {{best_admin_untreated}} </span> 
                              <br>
                              <span class="text-primary"
                              style="font-size:16px; visibility: hidden;"
                              > 
                              Nothing Here -
                              </span>
                              <span class="text-danger" style="font-size:16px; visibility: hidden;"> {{best_sch_untreated}} </span>
                            </div>
                          </div>
                          <div>
                            <span class="text-primary" style="font-size:16px"> Pry. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{admin_primary}} </span> 

                            <br>
                            <span class="text-primary" style="font-size:16px"> Jnr. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{admin_junior}} </span> 
                            <br>
                            <span class="text-primary" style="font-size:16px"> Snr. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{admin_senior}} </span> 
                            <br>
                            <span class="text-primary" style="font-size:16px"> Combined -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{admin_combined}} </span> 
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">    
                  <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div class="">
                      <div class="widget-chart-content">
                        <div class="widget-chart-flex">
                          <div style="border-right: 1px solid black;" class="mr-3 pr-3">
                            <div class="widget-title">
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Best Teacher - 
                              </span> 
                              <span class="text-danger" style="font-size:16px"> {{total_applicants}} </span> 
                              <br>
                              
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Treated -
                              </span>
                              <span class="text-danger" style="font-size:16px"> {{total_treated}} </span> 
                              <br>
                              <span class="text-primary"
                              style="font-size:16px"
                              > 
                              Untreated -
                              </span>
                              <span class="text-danger" style="font-size:16px"> {{total_untreated}} </span> 
                              <br>
                              <span class="text-primary"
                              style="font-size:16px; visibility: hidden;"
                              > 
                              Nothing Here
                              </span>
                              <span class="text-danger" style="font-size:16px; visibility: hidden;"> {{}} </span>
                            </div>
                          </div>
                          <div>
                            <span class="text-primary" style="font-size:16px"> Pry. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{teacher_primary}} </span> 

                            <br>
                            <span class="text-primary" style="font-size:16px"> Jnr. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{teacher_junior}} </span> 
                            <br>
                            <span class="text-primary" style="font-size:16px"> Snr. -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{teacher_senior}} </span> 
                            <br>
                            <span class="text-primary" style="font-size:16px"> Combined -  </span> 
                            <span class="text-danger" style="font-size:16px"> {{teacher_combined}} </span> 
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
              <div class="col-md-6 mb-2">
                  <ManageAwards />
              </div>
              <div class="col-md-6 mb-2">
                  <ManageAwardApplicants />
              </div>
              </div>
          </div>
        </div>
      </div>
    </transition>
  
   
  </div>
</template>

<script>
import toastr from "toastr";
import Pagination from "@/Layout/Components/Pagination";
import PageTitle from '@/Layout/Components/PageTitle'

import Main from '@/Layout/Wrappers/baseLayout'
import { library } from '@fortawesome/fontawesome-svg-core'
import VueElementLoading from "vue-element-loading";
import ManageAwardApplicants from "./ManageAwardApplicants/Index.vue";
import ManageAwards from "./ManageAwards/Index.vue";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)


export default {
  components: {
    Pagination,VueElementLoading,
    'font-awesome-icon': FontAwesomeIcon,ManageAwardApplicants,ManageAwards,PageTitle,
  },
  computed: {},
  mounted() {
      this.getBestTeacherAnalytics()
      this.getBestAdminAnalytics()
      this.getBestSchoolAnalytics()
  },
  data() {
    return {
      heading:"Manage Awards and Applicants",
      icon: 'pe-7s-piggy icon-gradient bg-tempting-azure',
      subheading:"",
      bestTeacherAnalytics:{},
      total_untreated:'',
      total_applicants:'',
      total_treated:'',
      best_admin_untreated:'',
      best_admin_treated:'',
      best_admin_applicants:'',
      best_sch_untreated:'',
      best_sch_treated:'',
      best_sch_applicants:'',
      sch_primary:'',
      sch_junior:'',
      sch_senior:'',
      sch_combined:'',
      teacher_primary:'',
      teacher_junior:'',
      teacher_senior:'',
      teacher_combined:'',
      admin_primary:'',
      admin_junior:'',
      admin_senior:'',
      admin_combined:'',
     
    };
  },
  methods: {
    getBestTeacherAnalytics() {
        let url = this.route('awards.admin.best_teachers.get_teachers_analytics');
        axios.get(url)
        .then(res => {
            this.total_applicants = res.data.total_applicants;
            this.total_treated = res.data.total_treated;
            this.total_untreated = res.data.total_untreated;
            this.teacher_primary = res.data.primary;
            this.teacher_junior = res.data.junior;
            this.teacher_senior = res.data.senior;
            this.teacher_combined = res.data.combined;
        })
    },
    getBestAdminAnalytics() {
        let url = this.route('awards.admin.best_admin.get_admin_analytics');
        axios.get(url)
        .then(res => {
            this.best_admin_applicants = res.data.total_applicants;
            this.best_admin_treated = res.data.total_treated;
            this.best_admin_untreated = res.data.total_untreated;
            this.admin_primary = res.data.primary;
            this.admin_junior = res.data.junior;
            this.admin_senior = res.data.senior;
            this.admin_combined = res.data.combined;
        })
    },
    getBestSchoolAnalytics() {
        let url = this.route('awards.admin.best_school.get_sch_analytics');
        axios.get(url)
        .then(res => {
            this.best_sch_applicants = res.data.total_applicants;
            this.best_sch_treated = res.data.total_treated;
            this.best_sch_untreated = res.data.total_untreated;
            this.sch_primary = res.data.primary;
            this.sch_junior = res.data.junior;
            this.sch_senior = res.data.senior;
            this.sch_combined = res.data.combined;
        })
    },
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style></style>
