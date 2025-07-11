<template>
  <div>
            <div class="card mb-3 p-3 text-left">
                <div class="widget-chart-content">
                    <div class="widget-chart-flex">
                        <div class="row">
                            <div class="widget-title col-12 col-md-12 mb-3">
                                <i class="header-icon fa fa-search"></i>
                                <strong>Search School</strong>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">BECE Batches</span>
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filters.admissions"
                            >
                                <option value="">--select--</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">BECE Batches</span>
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filters.batches"
                            >
                                <option value="">--select--</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="input-group">
                            <input type="text"  autocomplete="off" class="form-control mb-1" placeholder="School Name or ID"
                            v-model="filter.school">
                        </div>
                    </div>
                    <div class="col-md-1 col-12 text-center" >
                        <button
                            tabindex="0"
                            class="btn btn-primary mobile_view"
                            @click="
                            $bvModal.show('show_school_search');
                            "

                        >
                            Search
                        </button>
                    </div>

                    </div>

                    <div class="col-12 my-3">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="bg-primary text-white">
                                            <th>Schools</th>
                                            <th>Population</th>
                                            <th>Registered</th>
                                            <th>CAS Upload</th>
                                            <th>Result</th>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td></td>
                                                <td>
                                                    <table class="table table-borderless">
                                                        <tr>
                                                            <td>Male</td>
                                                            <td>Female</td>
                                                            <td>Total</td>
                                                        </tr>
                                                    </table>

                                                </td>
                                                <td>
                                                    <table class="table table-borderless">
                                                        <tr>
                                                            <td>Male</td>
                                                            <td>Female</td>
                                                            <td>Total</td>
                                                        </tr>
                                                    </table>

                                                </td>
                                                <td>
                                                    <table class="table table-borderless">
                                                        <tr>
                                                            <td>Male</td>
                                                            <td>Female</td>
                                                            <td>Total</td>
                                                        </tr>
                                                    </table>

                                                </td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                </div>
            </div>

    </div>
</template>

<script>
import VueElementLoading from 'vue-element-loading';
// import showStudentSearch from './showStudentSearch';

export default {
  props:{

  },
  components: {
    VueElementLoading,
    // showStudentSearch,
  },
  data() {
    return {
        loading : false,
        user_types:{},
        filters:{},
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
