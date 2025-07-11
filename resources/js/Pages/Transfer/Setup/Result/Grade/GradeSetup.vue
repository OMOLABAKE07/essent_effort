<template>
  <div class="app-inner-layout">
      <!-- <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title> -->
    <div class="main-card mb-4 card">
      <VueElementLoading
        :active="Loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header">
        <i class="header-icon pe-7s-check icon-gradient bg-plum-plate"></i>Bece result Grade Range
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
                   @click="$bvModal.show('set-grade')"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Set New Grade</span>
                </button>
                <!-- <button
                  type="button"
                  tabindex="0"
                  class="dropdown-item"
                   @click="$bvModal.show('set-resumption')"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Set Resumption</span>
                </button> -->
              </div>
            </b-dropdown>
          </div>
      </div>
      <div class="card-body">
  
            <div role="alert" class="mbg-3 alert alert-info alert-dismissible fade show">
              <span class="fa fa-info-circle"></span> <strong>Use the select input fields below to switch between admissions to see the grades for each admissions respectively.</strong>
            </div>
  
            <div class="row">
               <div class="col-sm-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Admissions</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.admission_id" @change="getSettings()">
                            <option value="">-- Admission --</option>
                            <option v-for="(admission, i) in admissions"  :value="admission.id" :key="i">{{admission.session.session_name}}|{{admission.admission_name}}</option>
                        </select>
                    </div>
                </div>
  
                 <!-- <div class="col-sm-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Division</span>
                        </div>
                    <select
                      class="form-control custom-select"
                      v-model="filter.div_id"
                      @change="getSettings()"
                    >
                      <option value="">-- Select Division --</option>
                      <option
                        v-for="division in divisions"
                        :key="division.id"
                        :value="division.id"
                      >
                        {{ division.name }}
                      </option>
                    </select>
                    </div>
                </div> -->
  
            </div>
            <div class="row">
              <div class="col-md-12">
                <!-- <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" /> -->
                <table class="table table-sm table-striped table-bordered table-hover" v-if="grades_result.data.length">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="15%">Admission name</th>
                      <th width="15%">Maximum Score</th>
                      <th width="15%">Minimum Score</th>
                      <th width="15%">Grade</th>
                      <th width="20%">Remark</th>
                      <th width="20%">Status</th>
                      <th width="15%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                     <tr v-for="(gr, i) in grades_result.data" :key="i">
                       <td> {{ i + 1}} </td>
                       <td>{{gr.amdissions && gr.amdissions.admission_name}}</td>
                       <td>{{gr.max_score}}</td>
                       <td>{{gr.min_score}}</td>
                       <td>{{gr.grade}}</td>
                       <td>{{gr.remark}}</td>
                       <td>
                          <div class="mb-2 mr-2 badge badge-pill" :class="{ 'badge-success': gr.status == 'active', 'badge-danger':  gr.status == 'inactive' }">
                            {{gr.status}}
                          </div>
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
                                   @click="$bvModal.show('edit-grade'); setCurrent(gr);"
                                >
                                  <i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
                                  <span>Edit</span>
                                </button>
                              </div>
                              <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      v-if="gr.status == 'inactive'"
                                      @click="activateStatus(gr.id)"
                                    >
                                      <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                      <span>Activate</span>
                                    </button>
                                  </div>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      v-if="gr.status == 'active'"
                                      @click="dectivateStatus(gr.id)"
                                    >
                                      <i class="pe-7s-switch icon-gradient bg-danger mr-2"></i>
                                      <span>Deactivate</span>
                                    </button>
                                  </div>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="deleteGrade(gr.id)"
                                    >
                                      <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                                      <span>Delete</span>
                                    </button>
                                  </div>
                            </b-dropdown>
                          </div>
                       </td>
                     </tr>
                  </tbody>
                </table>
                <div class="col-md-12 alert alert-info text-center" v-else>
                  <h4>NO RECORD FOUND</h4>
                </div>
              </div>
          </div>
  
      </div>
  
  
      <!-- Create bece/grade/result Modal  -->
      <b-modal :id="'set-grade'" hide-footer>
          <template v-slot:modal-title>
            Set Grade
            <b-badge href="#" variant="info" id="sessTermCreate" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'sessTermCreate'"
            :placement="'right'"
            title="Set New Grade"
            triggers="hover focus"
            :content="'Here allow admin to add new grade to the existing one of their preference then click on save button.'"
          ></b-popover>
          <set-grade
            :my_modal="this.$bvModal" @gradeCreated="getSettings"
            :admissions="admissions"
          />
      </b-modal>
  
      <!-- Set Resumption Modal  -->
      <b-modal id="set-resumption" hide-footer>
          <template v-slot:modal-title>
            Set resumption And Closing Date
            <b-badge href="#" variant="info" id="sessTermCreate" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'sessTermCreate'"
            :placement="'right'"
            title="attach Session/Term Help"
            triggers="hover focus"
            :content="'Here, you can attach term to session and set it active.'"
          ></b-popover>
          <set-resumption
            :my_modal="this.$bvModal"
          />
      </b-modal>
  
       <!-- Edit Session/Term Modal  -->
      <b-modal :id="'edit-grade'" hide-footer>
          <template v-slot:modal-title>
            Edit Grade
            <b-badge href="#" variant="info" id="editGradeInfo" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'editGradeInfo'"
            :placement="'right'"
            title="Edit Grade"
            triggers="hover focus"
            :content="'Here allow you to edit your grade to your own preference by filling the dialog box appropriately then click on save button.'"
          ></b-popover>
          <EditGrade
            :my_modal="this.$bvModal" @gradeUpdated="getSettings" :grade="currentGrade"
          />
      </b-modal>
    </div>

  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import SetGrade from "./SetGrade";
import EditGrade from "./EditGrade";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import SetResumption from "./SetStartAndClosingDate.vue";
// import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";


export default {
   components: {
    "font-awesome-icon": FontAwesomeIcon,
    "set-grade" : SetGrade,
    VueElementLoading,
    EditGrade,
    PageTitle,
    "set-resumption" :SetResumption
  },
  // layout: (h, page) => h(Main, [page]),
  data() {
    return {
      grades_result: {data:[]},
      Loading: true,
      sesterms: [],
      currentGrade: {},
      heading: "Bece result Grade Setup ",
      subheading: "",
      icon: "pe-7s-study icon-gradient bg-ripe-malin",
      divisions:{},
      filter: {
        admission_id: '',
      },
      admissions:[]
    };
  },
  methods: {
      setCurrent(data){
          this.currentGrade = data;
      },
      
      getAllAdmission(){
        this.Loading = true;
        axios
        .get(route("admission.admin.bece.result.grade.all_admission"))
        .then(res => {
            this.admissions = res.data;
        })
        .catch(err => {
            swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.Loading = false;
        });
      },
      
      
      getSettings(url = false){
        this.Loading = true;
        let uri = url ? url : route("admission.admin.bece.result.grade.all");
        axios
        .post(uri, { filters: this.filter })
        .then(res => {
            this.grades_result = res.data;
        })
        .catch(err => {
            swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.Loading = false;
        });
      },
      
      deleteGrade(id){
        this.$swal({
          icon: "warning",
          title: "Delete Grade",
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
              this.Loading = true;
            axios
            .post('/admission/admin/bece/result/grade/delete',{id:id})
            .then(res => {
                this.getSettings();
            })
            .catch(err => {
                swal("Error", err.response.data.message, "error");
            })
            .finally(er => {
                this.Loading = false;
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
          }
        });
      },
      activateStatus(g) {
        this.$swal({
          icon: "warning",
          title: "Change Grade Status",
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
            this.Loading = true;
            axios
              .post(
                "/admission/admin/bece/result/grade/manage_status", {d:g,status:'active'})
              .then((data) => {
                toastr["success"]("Grade status changed successfully", "Success");
                this.getSettings();
              })
              .catch((error) => {
                this.$swal("Error", this.getMessage("failedMessage"), "error");
                this.Loading = false;
              });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
          }
        });
      },
       dectivateStatus(g) {
        this.$swal({
          icon: "warning",
          title: "Change Grade Status",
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
            this.Loading = true;
            axios
              .post(
                "/admission/admin/bece/result/grade/manage_status", {d:g,status:'inactive'})
              .then((data) => {
                toastr["success"]("Grade status changed successfully", "Success");
                this.getSettings();
              })
              .catch((error) => {
                this.$swal("Error", this.getMessage("failedMessage"), "error");
                this.Loading = false;
              });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
          }
        });
      },
  },
 beforeCreate(){
      axios
        .get(route('api.get_active_term'))
        .then((res) => {
            // this.st_active = res.data.data.id;
            this.filter.sesterm_id = res.data.data.id;
            //this.session_term = res.data.session + ' - ' + res.data.term;
        })
        .catch((err) => {
            // swal("Error", "Unable to fetch active session-term", "error");
        })
        .finally(() => {
            this.loading = false;
        });

      axios
        .get(route('api.divisions'))
        .then((res) => {
            this.filter.div_id = res.data.data[0].id;

        })
        .catch((err) => {
            // swal("Error", "Unable to fetch active week", "error");
        })
        .finally(() => {
            // this.simpleLoading = false;
        });
 },
  mounted: function () {
    
    this.getSettings()
    this.getAllAdmission()
  },
};
</script>

<style scoped>

</style>
