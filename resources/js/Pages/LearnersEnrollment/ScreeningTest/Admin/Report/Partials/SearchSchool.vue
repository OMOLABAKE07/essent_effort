<template>
  <div>
            <div class="card mb-3 p-3 text-left">
                <div class="row">
                    <div class="col-12 my-3">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th :rowspan="2">LGA</th>
                                                <th :rowspan="2">No of School</th>
                                                <th>Apply To</th>
                                                <th>Apply From</th>
                                                <th>Admitted to</th>
                                                <th>Admitted From</th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td></td>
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
                                                <td>
                                                    <table class="table table-borderless">
                                                        <tr>
                                                            <td>Male</td>
                                                            <td>Female</td>
                                                            <td>Total</td>
                                                        </tr>
                                                    </table>

                                                </td>
                                                <!-- <td></td> -->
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
