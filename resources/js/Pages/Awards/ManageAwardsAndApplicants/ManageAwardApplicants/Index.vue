<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <div class="row">
                <div class="col-6">
                  <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                  Manage  Award Applicants
                </div>
                
              </div>
            </div>
           
        </div>

        <div class="card-body">
            <div class="row mb-3">


              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Session</span>
                  </div>
                  <select 
                    @change="getAwardApplicants(filters);passAwardApplicants(filters)" 
                    class="form-control custom-select" 
                    v-model="filters.ses_id"
                  >
                      <option value="">-- Select -- </option>
                      <option v-for="ses_term in session" :key="ses_term.id"
                          :value="ses_term.id">{{ses_term.session_name}}
                      </option>
                  </select>
                </div>
              </div>
                <div class="col-md-6 mb-3" v-if="winnerDetails.length && current_session==filters.ses_id && winner_selected!= false">
                  <button type="button" 
                    @click="$bvModal.show('pick-winner');current=winnerDetails" 
                      class="btn btn-success float-right">Pick Winner
                  </button>
                </div>
            
            </div>
            <div class="scroll-area-lg">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <table v-if="allApplicants.data.length"
                class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            >
                <thead>
                <tr>
                    <th >#</th>
                    <th >Name</th>
                    <th >Award</th>
                    <th >Session</th>
                    <th >Status</th>
                    <th >Action</th>
                </tr>
                </thead>
                <tbody >
                  <tr v-for="(s,i) in allApplicants.data" :key="i">
                      <td>{{i + 1}}</td>
                      <td>{{(s.full_name)? s.full_name : s.sch_name}}</td>
                      <td>{{(s.name)}}</td>
                      <td>{{s.session_name}}</td>
                      <td>
                      <span
                          class="badge"
                          :class="{
                          'badge-warning' : s.status == 'Pending',
                          'badge-success' : s.status == 'Approved',
                          'badge-danger' : s.status == 'Declined',
                          }"
                      >
                      {{s.status}}
                      </span>
                      </td>
                      <td>
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                            <span slot="button-content">
                                <font-awesome-icon icon="th"/>
                            </span>
                            <a v-if="s.sch_id" :href="'/awards/admin/manage-admin/view_school/'+s.sch_id+'/'+ s.award_type_id"  target="blank">
                              <div> 
                                  <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="setId(s)"
                                  >
                                  <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                  <span>View</span>
                                  </button>
                              </div>
                            </a>
                            <a v-else :href="'/awards/admin/manage-admin/view_applicants/'+s.user_id+'/'+ s.award_type_id"  target="blank">
                              <div> 
                                  <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="setId(s)"
                                  >
                                  <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                  <span>View</span>
                                  </button>
                              </div>
                            </a>
                            </b-dropdown>
                        </div>
                      </td>
                  </tr>
                </tbody>
            </table>
            <div v-else-if="filters.ses_id != current_session " class="alert alert-info shadow-sm text-center">
                <p>There is no data for the current session, please change session to see previous applicants</p>
            </div>
            <div v-else class="alert alert-info shadow-sm text-center">
                <p>No record found. Please select an award category from the <br> "<strong>MANAGE AWARDS</strong>" Section</p>
            </div>
            
            </div>
        </div>
         <div class="text-right card-footer">
            <pagination :links="allApplicants.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
          </div>
        <b-modal id="pick-winner" hide-footer :title="'Select Award Winner'">
          <pickWinner :my_modal="$bvModal" :current="current" />
        </b-modal>
    </div>


  
  </div>
</template>
<script>
  import Main from '@/Layout/Wrappers/baseLayout'
  import PageTitle from '@/Layout/Components/PageTitle'

  import Pagination from "@/Layout/Components/Pagination";
  import VueElementLoading from "vue-element-loading";
  import toastr from "toastr";
  import swal from "sweetalert";
  import { library } from "@fortawesome/fontawesome-svg-core";

  import Spinner from "vue-spinkit";
  import scoreApplicant from "./Partials/score-applicant";
  import pickWinner from "./Partials/pick-winner";
  // import EditPhetTopic from "./Partials/edit-phet-topic";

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
  import { bus } from "@/app.js"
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
      Spinner,
      VueElementLoading,
      pickWinner
   
    },
    layout: (h, page) => h(Main, [page]),
    data() {
      return {
        loading: false,
        picLoading: false,
        search: "",
        states: {},
        filters: {},
        phetSubjects: { data: [] },
        currentSubject: {},
        duplicates: {},
        currentPg:false,
        selectedStatus:false,
        awardId:{},
        componentStatus:false,
        current:[],
        winnerDetails:[],
        current_session:this.$page.props.active_session.session_id,
        form: new Form({
          img: "",
          id: "",
        }),
        data:{},
        allApplicants:{data: []},
        session:{},
        winner_selected:false

      };
    },
  
    created (){
      bus.$on('data', (data) => {
        this.awardId = data.award_type_id;
        this.winnerDetails = this.allApplicants;
        this.getAwardApplicants(this.filters);
        this.passAwardApplicants(this.filters);
        this.get_winner_availability();   
      })
    },
    methods: {
      setId(d) {
        this.currentAward=d;
        bus.$emit('data', d)
      },
      searchData() {
        this.filter.search = this.search;
        this.getAwardApplicants(this.filter);
      },
      getAwardApplicants(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.route("awards.admin.manage-admin.get_applicants");
        axios
          .post(uri, { filters:filters, awardId:this.awardId })
          .then((res) => {
            this.allApplicants = res.data;
          })
          .catch((err) => {
            this.loading = false;
          })
          .finally(() => {
            this.loading = false;
          });
      },
      passAwardApplicants(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.route("awards.admin.manage-admin.pass_applicants");
        axios
          .post(uri, { filters:filters, awardId:this.awardId })
          .then((res) => {
            this.winnerDetails = res.data;
          })
          .catch((err) => {
            this.loading = false;
          })
          .finally(() => {
            this.loading = false;
          });
      },
      // method to get the next page of items
      getNextPage(k) {
        this.getAwardApplicants(this.filter, k);
        this.currentPg = k
      },
      closeMe(param) {
        this.$bvModal.hide(param);
      },
     
      closeMe() {
          this.my_modal.hide("pick-winner");
      },

      setCurrent(d) {
        this.currentTopic=d;
      },
      getAllSession(){
        this.loading = true;
        axios
        .get(this.route('api.sessions'))
        .then((res) => {
          this.session = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
      },
      get_winner_availability(){
        let payload={
          award_type:this.awardId
        }
        axios.post(this.route('awards.admin.manage-admin.get_winner_availability'), payload)
        .then(res => {
          if(res.status == 201){
            this.winner_selected = true;
          } else {
            this.winner_selected = false;

          }
          // toastr.success('Winner Selected for currnet session!!!');
        }).catch( err => {
            // toastr.error('Unable to  set Applicant as winner');
        })
      },
      closeMe() {
          this.my_modal.hide("pick-winner");
      },
     
    },
    mounted() {
      this.getAllSession();
      this.passAwardApplicants(this.filter);
      this.filters.ses_id = this.$page.props.active_session.session_id;
      this.get_winner_availability();
      // console.log(this.current_session, this.filters.ses_id);
      // console.log(this.winner_selected)
      // console.log(this.winnerDetails.length)
    },
  };
</script>



<style scoped>
  .profile {
    color: #16181b !important;
  }
  .profile:hover {
    text-decoration: none !important;
  }
  .img {
    width: 40px;
    height: 40px;
  }
  .display {
    transition: ease-in-out .3s !important;
    display: none;
  }
</style>