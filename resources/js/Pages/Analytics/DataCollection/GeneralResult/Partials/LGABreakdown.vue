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
                      <div class="table-responsive" v-if="lga_breakdown.length">
                          <table class="table table-bordered table-striped table-hover">
                              <thead>
                                  <tr>
                                  <th width="5%">#</th>
                                  <th width="40%">LGA</th>
                                  <th  width="5%" class="text-center">Total</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <tr v-for="(dt, index) in lga_breakdown" :key="index">
                                      <td class="text-muted">{{ index + 1 }}</td>
                                      <td>{{dt.lganame}}</td>
                                      <!-- <td>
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
                                      </td> -->
                                      
                                      <td class="text-center">
                                          <span style="cursor: pointer" @click="setCurrent(dt)" class="text-info font-weight-bold">
                                              {{dt.TOTAL}}%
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
                <!-- <div class="card-footer">
                  <pagination
                      :links="schools_breakdown.links"
                      v-on:fetchDataFrom="getNextPage($event)"
                  ></pagination>
                </div> -->
              </div>
            </div>
          </div>
        </transition>
  
  
      <b-modal id="students_breakdown" size="xl" hide-footer>
        <template v-slot:modal-title>
          <b class="text-capitalize">{{filters.className}}</b> Result <b class="text-capitalize">{{filters.gender}} 
          {{filters.type}}</b> Rate Breakdown for <b>{{filters.lganame}}</b> LGA
        </template>
        <PerformanceTableStudentBreakdown :my_modal="this.$bvModal" :filters="filters"   />
      </b-modal>
    </div>
  </template>
      
  <script>
        
  import VueElementLoading from "vue-element-loading";
  import PerformanceTableStudentBreakdown from './PerformanceTableStudentBreakdown'
  
  import toastr from "toastr"
  export default {
    props:['my_modal', 'filters'],
    components: {
      VueElementLoading,
      PerformanceTableStudentBreakdown
    },
    data() {
      return {
        loading: false,
        current:{},
        schools_breakdown:{data:[]},
        lga_breakdown:{},
        currentBrkDwn:{},
        filterType:{},
      };
    },
    methods: {
        fetchLGABreakdown(url = false, filters = null) {
            this.loading = true
            let uri = url ? url : route("datacollection.admin.result.performance_table.lga_breakdown"); 
            axios.post(uri, {filters: this.filters})
                .then(res => {
                    this.lga_breakdown = res.data.data
                })
                .catch(err => {
                    console.log(err.response.data.message)
                })
                .finally(() => this.loading = false)
        },
        setCurrent(d) {
            this.filters.lga_id = d.lga_id
            this.filters.lganame = d.lganame
            this.$bvModal.show('students_breakdown')
        }
    },
    mounted() {
      this.fetchLGABreakdown()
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