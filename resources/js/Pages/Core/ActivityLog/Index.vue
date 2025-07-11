<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
               Activiy Log
              </div>
            
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-lg-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">User</span>
                    </div>
                    <input type="text" 
                      class="form-control" placeholder="Search for user activity" 
                      v-model="query"
                      @keyup="searchUser"
                    >
                    <div class="panel-footer bg-light mt-5" v-if="users.length" style="position:absolute; z-index:1000;">
                      <ul class="list-group">
                        <li v-for="user in users" :key="user.id" class="list-group-item" id="hover" @click="setCurrUser(user)">
                            {{ '  '+ '  '+ user.fullname + '  '+ ' - '+'  ' + '('+ user.userid + ')' }}
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">From</span>
                    </div>
                    <input type="date" 
                      class="form-control" 
                      v-model="filter.from_date"
                    >
                  </div>
                </div>
                <div class="col-lg-2 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">To</span>
                    </div>
                    <input type="date" 
                      class="form-control" 
                      v-model="filter.to_date"
                    >
                  </div>
                </div>
                <div class="col-lg-2 mb-2" v-if="query || (filter.to_date && filter.from_date)">
                  <button class="btn btn-block btn-success" @click="getPaginatedLogs(filter)">
                    Filter
                  </button>
                </div>
                <div class="col-lg-2 mb-2" v-if="query || filter.to_date || filter.from_date">
                  <button class="btn btn-block btn-danger" @click="clearInput">
                    Clear
                  </button>
                </div>
              </div>
              
              <div class="">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                <div class="table-responsive-sm">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                        <th>#</th>
                        <th>Activity</th> 
                        <th>Time</th> 
                        <th width="5%">Action </th>
                    </thead>

                    <tbody class="velmld-parent">
                        <tr v-for="(log, index) in activity_data.data" :key="log.id" class="p-3">
                            <td>{{index + 1}}</td>
                            <td>
                              {{log.description}}
                            </td>
                            <td>
                                <span class="text-success">
                                    {{log.created_at | moment("dddd, MMMM Do YYYY") }}
                                </span>
                            </td>
                            <td>
                            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                <font-awesome-icon icon="th" />
                                </span>
                                <div>
                                  <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="setCurrent(log); $bvModal.show('activityDetails')"
                                      
                                  >
                                      <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                      <span>View Details</span>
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
              <!-- <wid /> -->
            </div>
            <div class="card-footer">
                <pagination :links="activity_data.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- View Activity Details  -->
    <b-modal id="activityDetails" hide-footer title="Activity Details">
      <activityDetails :activity="current_activity" :my_modal="this.$bvModal" />
    </b-modal>
  </div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from '@fortawesome/fontawesome-svg-core'
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import wid from "./widget.vue";
import activityDetails from "./ActivityDetails";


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
    PageTitle,
    Pagination,
    wid,
    'font-awesome-icon': FontAwesomeIcon,
    VueElementLoading,
    activityDetails,
  },
  data() {
    return {
      heading: 'Activity log',
      subheading: 'Manage the activities of the users in the application',
      icon: 'pe-7s-plane icon-gradient bg-tempting-azure',
      loading: false,
      activity_data:{data:[]},
      current_activity:"",
      query:'',                       //  variable to hold text from search field
      users:{},
      filter: {
        from_date: '',
        to_date: '',
        user_id: ''
      }   
    }
  },
  
    methods: {
      setCurrent(activity) {
        this.current_activity = activity;
      },
      clearInput() {
        this.filter.from_date = ''
        this.filter.to_date = ''
        this.filter.user_id = ''
        this.getPaginatedLogs(this.filter)
      },
      getPaginatedLogs(fil = null, url = false){
          this.loading = true
          let uri = url ? url : this.route('core.activity-log.paginated')
          axios
            .post(uri, { filters: fil })
            .then((res) => {
              this.activity_data = res.data.data;
            })
            .catch((err) => {})
            .finally(() => this.loading = false);
      },
      getNextPage(k){
          this.getPaginatedLogs(this.filters, k)
      },
      // function to search user (returns 5 at a time)
      searchUser(url = false){
          axios
              .post(this.route("core.activity-log.search_user"), { filters: this.query })
              .then((res) => {
                  this.users = res.data;
                  this.users.forEach(user => {
                      if(user.mname == null){
                          Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                      }     else{
                          Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                      }             
                  });       
              })
              .catch((err) => {
              })
              this.users = [];
      },
      // function to query DB based on the user selected
      setCurrUser(data){
          this.query = data.fullname
          this.filter.user_id = data.id
          this.users = ''
          // if(data !== 0) {
          //   this.loading = true;
          //   let uri = this.route("core.activity-log.user_log",data);
          //     axios
          //       .post(uri, {paginate: true})
          //       .then((res) => {
          //         this.activity_data = res.data.data
          //         this.activity_data.data.forEach(activity=>{
          //           if(activity.mname == null){
          //             Object.assign(activity,{fullname: activity.lname + '   ' + activity.fname})
          //           }else{
          //             Object.assign(activity,{fullname: activity.lname + ' ' + activity.fname + '  ' + activity.mname })
          //           }
          //         });
          //         this.query = '';
          //         this.users = '';
                      
          //       })
          //       .catch((err) => {
          //         // swal("Error", this.getMessage("fetchError", ['Activities']), "error");
          //       })
          //       .finally(() => {
          //         this.loading = false;
          //       });
              
          // } else {
          //   console.log("error");
          // }
      },
    },
  layout: (h, page) => h(Main, [page]),
  mounted(){
    this.getPaginatedLogs();
  }
}
</script>

<style></style>
