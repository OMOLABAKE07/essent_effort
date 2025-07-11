<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage   Awards
        </div>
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
                @click="$bvModal.show('activateawards');"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early"></i>
                <span>Activate Award for Current <br> Session</span>
              </button>
            </div>
            <!-- <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early "></i>
                <span>Deactivate Award for Current <br> Session</span>
              </button>
            </div> -->
            <!-- <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-award')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Create Award</span>
              </button>
            </div> -->
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
         <div class="row mb-3">
            <div class="col-md-6 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Search Filter</span>
                </div>
                <input type="text" @keyup.enter="getAllSessionAwards(filter)" v-model="filter.search" class="form-control" placeholder="Award Name"/>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session</span>
                </div>
                <select 
                  @change="getAllSessionAwards(filter)" 
                  class="form-control custom-select" 
                  v-model="filter.ses_id"
                >
                    <option value="">-- Select -- </option>
                    <option v-for="ses_term in session" :key="ses_term.id"
                        :value="ses_term.id">{{ses_term.session_name}}
                    </option>
                </select>
              </div>
            </div>
          </div>
          <div class="scroll-area-lg">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <table
              v-if="allAwards.data.length"
              class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            >
              <thead>
                <tr>
                  <th >#</th>
                  <th >Award Title</th>
                  <th >Description</th>
                  <th >Status</th>
                  <th >Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(s,i) in allAwards.data" :key="i" >
                  <td>{{i + 1}} <span class="icon_span display" :id="`rowEmoji${i+1}`">👉</span></td>
                  <td>{{s.award_type && s.award_type.name}}</td>
                  <td>{{s.award_type && s.award_type.description}}</td>
                  <td>
                    <span
                      v-if="s.award_type"
                      class="badge"
                      :class="{
                        'badge-success' : s.status == 'active',
                        'badge-danger' : s.status == 'inactive',
                      }"
                    >
                    {{s && s.status}}
                    </span>
                  </td>
                  <td>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                      <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                          <font-awesome-icon icon="th" />
                        </span>
                        
                        <div v-if="s.status == 'active'"> 
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="deactivate(s,'inactive')"
                          >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Deactivate Award</span>
                          </button>
                        </div>
                        <div v-if="s.status == 'inactive'"> 
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="deactivate(s,'active')"
                          >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Activate Award</span>
                          </button>
                        </div>
                        <!-- <div>
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="deleteAward(s)"
                          >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Delete Award</span>
                          </button>
                        </div> -->
                        <div> 
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="setId(s)"
                          >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>View Applicants</span>
                          </button>
                        </div>
                      </b-dropdown>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
            <div v-else class="alert alert-info shadow-sm">
              <p>No record found</p>
            </div>
          </div>
      </div>
      <div class="text-right card-footer">
        <pagination :links="allAwards.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>

    <!-- Create Single Entry Modal  -->
    <!-- <b-modal id="create-award" hide-footer title="Create New Award">
      <create-award @created="getAllSessionAwards" :my_modal="$bvModal" />
    </b-modal> -->
    <b-modal id="edit-award" hide-footer title="Edit Award">
      <edit-award @editedAward="getAllSessionAwards" :data="currentAward" :my_modal="$bvModal" />
    </b-modal>
     <b-modal id="activateawards" hide-footer title="Activate Award for current session">
      <activateawards @activated="getAllSessionAwards" :awards="awards" :my_modal="$bvModal" :sessions="session" />
    </b-modal>
   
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
import createAward from "./Partials/create-award";
import activateawards from "./Partials/activateawards";
import EditPhetSubject from "./Partials/edit-award";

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
    "create-award": createAward,
    "edit-award": EditPhetSubject,activateawards,
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.filter.ses_id = this.$page.props.active_session.session_id;
    this.getAllSession();
    this.getAllAwards();
    this.getAllSessionAwards(this.filter);
   
  },
  data() {
    return {
      loading: false,
      picLoading: false,
      search: "",
      states: {},
      filter: {},
      allAwards: { data: [] },
      currentAward: {},
      duplicates: {},
      session:{},
      currentPg:false,
      selectedStatus:false,
      awards:[]
    };
  },
  methods: {
    searchData() {
      this.filter.search = this.search;
      this.getAllSessionAwards(this.filter);
    },
    getAllSessionAwards(filters = null, url = false) {
      this.loading = true;
      // let uri = url ? url : this.route("awards.admin.manage-admin.get_award");
      let uri = url ? url : this.route("awards.admin.manage-admin.get_award_by_session");
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.allAwards = res.data;
          // this.toggleIcon(true)
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllAwards(filters = null, url = false) {
      this.loading = true;
      // let uri = url ? url : this.route("awards.admin.manage-admin.get_award");
      let uri = url ? url : this.route("awards.admin.manage-admin.get_award");
      axios
        .post(uri, { filters: filters,clientRequest:true })
        .then((res) => {
          this.awards = res.data;
          // this.toggleIcon(true)
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.getAllSessionAwards(this.filter, k);
      this.currentPg = k
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },

    setCurrent(d) {
      this.currentAward=d;
    },
    setId(d) {
      this.currentAward=d;
      bus.$emit('data', d)
    },
    deleteAward(rec) {
      this.loading=true;
      this.$swal({
        icon: "warning",
        title: "Delete Award",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios.post(this.route("awards.admin.manage-admin.delete_award_type"), {id:rec.id})
            .then(({ data }) => {
                this.loading = false;
                document.querySelectorAll(`.icon_span`).forEach(item => {
                item.classList.add('display')
              });
                this.getAllSessionAwards();
                toastr.success('Award has been deleted successfully');
            })
            .catch((err) => {
                this.loading = false;
                if(err.response.status ==405) {
                  toastr.error('Award was not deleted');
                }
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
      });
    },
    deactivate(s,status){
      s.statuss=status
       this.loading=true;
      this.$swal({
        icon: "warning",
        title: `Deactivate  Award for session ${this.$page.props.active_session.session.session_name}`,
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios.post(this.route("awards.admin.manage-admin.toggle_status"), {data:s})
            .then(({ data }) => {
              this.loading = false;
              
              this.getAllSessionAwards();
              toastr.success('Award has been deactivated successfully');
            })
            .catch((err) => {
                this.loading = false;
                
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
      });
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
  },
  computed: {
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