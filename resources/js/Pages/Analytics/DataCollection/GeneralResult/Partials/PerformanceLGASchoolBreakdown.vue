<template>
    <div class="card">
     
      <transition name="fade" mode="out-in">
          <div class="row">
            <div class="col-sm-12">
              <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
              />
              <div class="mb-3 card">
                <div class="card-body">
                  <div>
                      <div class="table-responsive" v-if="schools_breakdown.data.length">
                          <table class="table table-bordered table-striped table-hover">
                              <thead>
                                  <tr>
                                  <th width="2%">#</th>
                                  <th width="40%">School Details</th>
                                  <th  width="10%" class="text-center">No of Students (Pass %)</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <tr v-for="(dt, index) in schools_breakdown.data" :key="index">
                                      <td class="text-muted">{{ index + 1 }}</td>
                                      <td>
                                          <div class="widget-content p-0">
                                              <div class="widget-content-wrapper">
                                                  <div class="widget-content-left mr-3">
                                                      <img width="42" height="50" :src="dt.school_logo" class="rounded"/>
                                                  </div>
                                                  <div class="widget-content-left">
                                                      <div class="widget-heading">
                                                          {{ dt.school_name }} {{ dt.lganame }}
                                                      </div>
                                                      <div class="widget-subheading">
                                                          {{ dt.school_type }} ({{ dt.school_category }})
                                                      </div>
                                                  </div>
                                                  <div class="widget-content-right">
                                                      <div class="badge badge-danger" v-if="dt.school_code">
                                                          {{ dt.school_code }}
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </td>
                                      
                                      <td class="text-center">
                                          <span style="cursor: pointer" @click="setCurrent(dt)" class="text-info font-weight-bold">
                                            <span class="text-dark">{{ dt.TOTAL }}</span> ({{calculatePercentage(dt.TOTAL, dt.TOTAL_REG)}}%)
                                          </span>
                                      </td>
                                  </tr>
                              </tbody>
                          </table>
                      </div>
                      <div class="alert alert-info shadow-sm" v-else>
                          <h4>No records found</h4>
                      </div>
                  </div>
                </div>
                <div class="card-footer">
                  <pagination
                      :links="schools_breakdown.links"
                      v-on:fetchDataFrom="getNextPage($event)"
                  ></pagination>
                </div>
              </div>
            </div>
          </div>
        </transition>
  
  
        <b-modal id="per_students_breakdown" size="xl" hide-footer>
            <template v-slot:modal-title>
            <b class="text-capitalize">{{ filters.classsName }} {{filters.subjectName}}</b> Result <b class="text-capitalize">{{filters.type}}</b>
                Rate Breakdown per student for <b class="text-capitalize">{{ filters.schoolName }}</b>
            </template>
            <performance-per-lga-students-breakdown :my_modal="this.$bvModal" :filters="filters" />
        </b-modal>
    </div>
  </template>
      
  <script>
        
  import VueElementLoading from "vue-element-loading";
  import Pagination from "@/Layout/Components/Pagination";

  import toastr from "toastr"
  import PerformancePerLGAStudentsBreakdown from './PerformancePerLGAStudentsBreakdown.vue';
  export default {
    props:['my_modal', 'filters'],
    components: {
      VueElementLoading,
      Pagination,
      "performance-per-lga-students-breakdown" : PerformancePerLGAStudentsBreakdown
    },
    data() {
        return {
            loading: false,
            schools_breakdown:{data:[]},
        };
    },
    methods: {
        fetchSchoolsBreakdown(url = false, filters=null) {
            this.loading=true;
            let uri = url ? url : route("datacollection.admin.result.performance_per_lga.school_breakdown");
            axios.post(uri, {filters: this.filters})
            .then(res => {
                this.schools_breakdown=res.data;
            }).catch(er => {
                console.log(er.response.data.message)
            }).finally(() => {
                this.loading=false;
            })
        },
        calculatePercentage(num, den) {
            return Math.round((num/den) * 100)
        },
        setCurrent(d) {
            this.filters.school_id = d.id
            this.filters.schoolName = d.school_name
            this.$bvModal.show('per_students_breakdown')
        },
        getNextPage(k) {
            this.fetchSchoolsBreakdown(k, this.filters);
        },
    },
    mounted() {
      this.fetchSchoolsBreakdown()
    },
  };
  </script>
      
<style>
  #chart-select {
    width: 38% !important;
    margin-left: 20%;
    display: inline;
  }
</style>