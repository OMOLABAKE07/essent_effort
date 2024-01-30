<template>
    <div class="card-hover-shadow-2x mb-3 card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
        <div class="card-header-tab card-header">
          <div
            class="
              card-header-title
              font-size-lg
              text-capitalize
              font-weight-normal
            "
          >
            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
            Subject Teacher History
          </div>
        </div>
        <div class="col-md-3 mb-3 mt-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Session</span>
            </div>
            <select
                class="form-control custom-select"
                v-model="filters.session" 
                @change="getTeachingHistory(filters)"
                >
                <option value="">-- choose --</option>
                <option
                  v-for="sess in sessions"
                  :key="sess.id"
                  :value="sess.id"
                >
                  {{ sess.session_name }}
                </option>
                
            </select>
          </div>
        </div>
        <div class="card-body" >
          <div class="shadow-sm table-responsive-sm" >
            <div class="table-responsive " v-if="teachingHistory.data.length !=''">
              <table
                class="
                  table
                  table-sm
                  table-striped
                  table-bordered
                  table-hover
                "
                
              >
                <thead>
                  <tr>
                    <th>#</th>
                    <th width="15%">Session</th>
                    <th width="15%">Session Term</th>
                    <th>School Name</th>
                    <th width="15%">Class</th>
                    <th >Subject</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(th, i) in teachingHistory.data" :key="i">
                    <td>{{i+1}}</td>
                    <td>{{th.session_term.session.session_name}}</td>
                    <td>
                    {{th.session_term.term.term_name}}</td>
                    <td>{{th.class_school.school.school_name}}</td>
                    <td>
                      
                      {{th.class_school.class_description[0]&& th.class_school.class_description[0].class_programme[0].programme[0].name}}
                      ({{th.class_school.class_description[0].class_programme[0] && th.class_school.class_description[0].class_programme[0].classess[0].name}} 
                      {{th.class_school.class_description[0].name}})
                    </td>
                    <td>{{th.subject.subject_name}}</td>
                    <td>
                      <div class="
                          btn-actions-pane-right
                          text-capitalize
                          actions-icon-btn
                        ">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <div>
                            <!-- <button type="button" tabindex="0" class="dropdown-item" @click="getScoreSheet(th)">
                              <span>Scoresheet</span>
                            </button> -->
                            <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                >
                                  <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                  <a
                                    style="width: 100% !important"
                                    :href="'/result/admin/uploads/teacher/scoresheet/view/' +th.id"
                                    class="profile"
                                    target="_blank"
                                  >View Score Sheet</a>
                                </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>
                    <!-- <td></td> -->
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12 col-12 badge badge-dark p-3" v-else>
              No Subject Teaching History Found
            </div>
            <div class="card-footer">
                <pagination
                  :links="teachingHistory.links"
                  v-on:fetchDataFrom="getNextPage($event)"
                ></pagination>
            </div>
          </div>

        </div>

    </div>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";



library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    user_id: String,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
  
  },
  data: function () {
    return {
        loading:false,
        teachingHistory:{},
        sessions:{},
        filters:{},
    };
  },

  methods: {
    // { user_id: this.user.id }
    // getTeachingHistory(){
    //       this.loading = true;
    //   axios
    //     .post(route("core.users.teachers.get_teaching_history",{user_id: this.user_id} ))
    //     .then((res) => {
    //      this.teachingHistory = res.data.data
    //      console.log(this.teachingHistory);
    //     })
    //     .catch((err) => {})
    //     .finally(() => {
    //       this.loading = false;
    //     });
    // },

    getTeachingHistory(filters = null, url = null) {
      
      this.loading = true;
      let uri = url ? url : this.route("core.users.teachers.getSubjectTeachingHistory",{user_id: this.user_id} );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
            this.teachingHistory = res.data.data
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    do_LoginAs(th) {
      this.$swal({
        icon: "info",
        title: "Login As " + th.user.lname + ' ' + th.user.fname,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: { id: th.user_id },
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    getSessions(){
      this.loading = true;
      axios
        .get(route("core.structure.calendar.session.index"))
        .then((res) => {
         this.sessions = res.data.data
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
 
    },

    // getScoreSheet(rec) {
    //   this.$swal({
    //     icon: "info",
    //     title: "Login As " + rec.lname + ' ' + rec.fname,
    //     text: "Are you sure you want to perform this operation?",
    //     showCancelButton: true,
    //     confirmButtonText: "Yes Continue!",
    //     cancelButtonText: "No, Exit!",
    //     cancelButtonColor: "#d92550",
    //     showCloseButton: true,
    //   }).then((result) => {
    //     if (result.value) {
    //       // this.$swal("Info", "Cannot delete question.", "info");
    //       this.$inertia.visit(route("dologin"), {
    //         method: "post",
    //         data: { id: rec.user_id },
    //         onFinish: (page) => {
    //           location.reload();
    //         },
    //       });
    //       this.$inertia.visit('/result/admin/uploads/scoresheet/view/' + rec.id);
          
    //     }
    //     else {
    //       this.$swal("Cancelled", "Operation Cancelled", "info");
    //     }
    //   });
    // },

    getNextPage(k) {
      this.getTeachingHistory(this.filters, k)
      this.currentLink =k;
    }
  },
  mounted: function () {
    this.filters.session = this.$page.props.active_session.session_id
    this.getSessions();
    this.getTeachingHistory();
  },
};
</script>