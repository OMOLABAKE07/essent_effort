<template>
  <div>
            <div class="card mb-3 widget-chart widget-chart2 text-left">
                <div class="widget-chart-content">
                <div class="widget-chart-flex">
                    <div class="row">
                        <div class="widget-title col-12 col-md-12 mb-3">
                            <i class="header-icon fa fa-search"></i>
                            <strong>Search School</strong>
                            
                        </div>

                        <div class="input-group col-md-10 col-12">
                            <input type="text"  autocomplete="off" class="form-control mb-1" style="width:250px" placeholder="School Name or ID"
                                v-model="filter.school">
                        </div>

                        

                        <div class="col-md-2 col-12 text-center" >
                        <!-- <b-dropdown no-flip text="Search" class="mb-2 mr-2" variant="primary" style="width:100%" > -->
                          <button 
                            
                            tabindex="0"
                            class="btn btn-primary mobile_view"
                            @click="
                              $bvModal.show('show_school_search');
                            "
                            
                          >
                            Search
                          </button>
                        <!-- </b-dropdown> -->
                      </div>

                    </div>
                </div>
                </div>
            </div>

            <!-- <b-modal id="show_student_search" hide-footer :title="'Student\'s Search Result'">
              <showStudentSearch 
              :my_modal="this.$bvModal"
              :searchFilter="filter"
              
              />
            </b-modal> -->

            <b-modal id="show_school_search" hide-footer :title="'School\'s Search Result'">
              <showSchoolSearch 
              :my_modal="this.$bvModal"
              :searchFilter="filter"
              />
            </b-modal>
        
    </div>
</template>

<script>
import VueElementLoading from 'vue-element-loading';
// import showStudentSearch from './showStudentSearch';
import showSchoolSearch from './showSchoolSearch';

export default {
  props:{
    
  },
  components: {
    VueElementLoading,
    // showStudentSearch,
    showSchoolSearch
  },
  data() {
    return {
        loading : false,
        user_types:{},
        search_type:'',
        user_type: '',
        users: [],
        filter: {
            school: ''
        },

    }
    
  },
  mounted() {
    
  },
  methods: {

  },
}
</script>

<style scoped>
@media only screen and (max-width:850px)   {
  .mobile_view{
        width:100%;
      }
} 
</style>