<template>
  <div>
    <div class="row">
          <!-- <VueElementLoading
            spinner="line-scale"
            color="var(--primary)"
          /> -->
      
          <div class="col-md-6">
            <div class="card mb-3 widget-chart widget-chart2 text-left">
              <div class="widget-chart-content d-flex justify-content-center align-items-center"">
                <div class="widget-chart-flex">
                  <div class="widget-title p-2" style="border: 1px solid #0b5a04; border-radius: 50%; background-color: #0b5a04;">
                    <i class="vsm-icon text-white fas fa-book" style="font-size: 22px;"></i>
                  </div>
                  <div
                    class="widget-subtitle opacity-7 pl-5"
                    style="border-left: 1px solid black; font-weight: bolder;"
                  >
                    <span style="font-size: 20px; color: #038201;">
                      {{ mappingCount.reviewerCount }}
                    </span>
                    <br />
                    <span>
                      Reviewers
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
          <div class="col-md-6">
            <div class="card mb-3 widget-chart widget-chart2 text-left">
              <div class="widget-chart-content d-flex justify-content-center align-items-center">
                <div class="widget-chart-flex ">
                  <div class="widget-title p-2" style="border: 1px solid #0b5a04; border-radius: 50%; background-color: #0b5a04;">
                    <i class="vsm-icon text-white fa fa-users" style="font-size: 22px;"></i>
                  </div>
                  <div
                    class="widget-subtitle opacity-7 pl-5"
                    style="border-left: 1px solid black; font-weight: bolder;"
                  >
                    <span>
                      <span style="font-size: 20px; color: #038201;">
                        {{ mappingCount.coordinatorCount }}
                      </span>
                      <br />
                      <span>
                        Coordinators
                      </span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
    </div>
    <div class="main-card mb-3 mt-3 card">
                  <VueElementLoading spinner="line-scale" color="var(--primary)" />
                  <div class="card-header">
                      <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                          Cordinator / Reviewer
                      </div>
                  </div>
                  <div class="card-body">
                      <div class="row">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Division</span>
                                </div>
                                <select 
                                  class="form-control custom-select"
                                  v-model="filter.divisionId"
                                >
                                  <option value="">-- Select Division -- </option>
                                  <option 
                                    v-for="div in divisions"
                                    :key="div.id"
                                    :value="div.id"
                                  >
                                  {{ div.name }}
                                  </option>
                                </select>
                              </div>
                          </div>
                          <div class="col-md-2 mb-3 align-items=center d-flex"
                            v-if="filter.divisionId"
                          >
                            <button
                              class="btn btn-sm btn-alternate btn-block"
                              @click="getSubjectMappings(); getMappingCount()"
                            >
                              FETCH
                            </button>
                          </div>
                      </div><br>
                      <!-- <div v-if="(prog_id !== '')&&(classDescId !== '')" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                          Select from the list of subjects below and allocate teacher to the subject

                      </div> -->
                      <div class="mb-3 card card-body">
                              <table class="able table-hover table-bordered table-sm">
                                  <thead style="background-color: #f0fae2;">
                                      <th>#</th>
                                      <th  width="30%">Subject Name</th>
                                      <th  width="35%">Coordinator's Name</th>
                                      <th  width="35%">Reviewer's Name</th>
                                  </thead>
                                  <tbody >
                                      <tr v-for="(mapping, i) in content_mappings" :key="i">
                                        <td>{{ i+1 }} </td>
                                        <td> {{ mapping.subject_name }}</td>
                                        <td>
                                          <div class="d-flex">
                                            <v-select 
                                              style="width: 100%;" 
                                              label="teacher_name" 
                                              v-model="selected_coordinator[i]" 
                                              :options="teacher_name"
                                              @input="setSelectedCoordinator(selected_coordinator[i], i)">
                                            </v-select>
                                            <span class="ml-3">
                                              <button class="btn btn-dark" @click="saveMappings(i, 'coordinator')">Add</button>
                                            </span>
                                          </div>
                                        </td>
                                        
                                        <td>
                                          <div class="d-flex">
                                            <v-select 
                                              style="width: 100%;" 
                                              label="teacher_name" 
                                              v-model="selected_reviewer[i]" 
                                              :options="teacher_name"
                                              @input="setSelectedReviewer(selected_reviewer[i], i)">
                                            </v-select>
                                            <span class="ml-3">
                                              <button class="btn btn-dark" @click="saveMappings(i, 'reviewer')">Add</button>
                                            </span>
                                          </div>
                                        </td>
                                      </tr>
                                  </tbody>
                              </table>
                      </div>
                  </div>
                  <!-- <div class="d-block text-right card-footer">
                      <pagination :links="subject_teachers.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                  </div> -->
              </div>
  </div>
  
</template>

<script>
import VueElementLoading from 'vue-element-loading'
import vSelect from 'vue-select'
import toastr from "toastr";
export default {
components: {
    VueElementLoading,
    'v-select': vSelect,
  },
  data() {
    return {
      divisions: {},
      division_classes: {},
      class_subject: {},
      getClassesLoading: false,
      loading: false,
      // teachers: { data: [] },
      teacher_name: [],
      // loading:false,
      // getSubjectLoading: false,

      selected_reviewer: [],
      selected_coordinator: [],
      filter: {
        classId: "",
        divisionId: "",
        userId:"",
        teacher_id: "",
      },
      class_name:"",
      content_mappings:'',
      mappingCount: "",
    };
  },
  
   methods: {
    setSelectedCoordinator(input, i) {
      this.content_mappings[i].coordinator_user_id = this.selected_coordinator[i].teacher_id;
    },

    setSelectedReviewer(input, i) {
      this.content_mappings[i].reviewer_user_id = this.selected_reviewer[i].teacher_id;
    },

    getDivisions() {
      let url = this.route("digital_content.content_creator.get_divisions_mapping");
      axios.get(url).then((res) => {
        this.divisions = res.data.data;
      });
    },

    getSubjectMappings(){
      this.loading = true
      this.selected_reviewer = [];
      this.selected_coordinator = [];
      axios
        .post("/digital_content/digital_cord_reviewer/get_subject", this.filter)
        .then((res) => {
          this.content_mappings = res.data.data;
          res.data.data.forEach((e, i) => {
            if(e.coordinator_user_id && e.coordinator_lname && e.coordinator_fname) {
              let selected = {
                teacher_id: e.coordinator_user_id,
                teacher_name: e.coordinator_lname + ' ' + e.coordinator_fname 
              }
              this.selected_coordinator[i] = selected
            }

            if(e.reviewer_user_id && e.reviewer_lname && e.reviewer_fname) {
              let selected = {
                teacher_id: e.reviewer_user_id,
                teacher_name: e.reviewer_lname + ' ' + e.reviewer_fname 
              }
              this.selected_reviewer[i] = selected
            }
          });
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        })
        .finally(() => {
          this.loading = false;
        });
    }, 
    getTeachers(filter = null, url = false) {
      // this.loading = true;
      let uri = url ? url : this.route("digital_content.content_creator.getTeachers");
      axios
        .post(uri, { filter: filter })
        .then((res) => {
          this.teachers = res.data.data;
          this.teacher_name = this.teachers.map((teacher) => {
          const fullname = teacher.fname + ' ' + teacher.lname;
          return { teacher_name: fullname, teacher_id: teacher.user_id }; 
          });
        })
        .catch((err) => {})
        .finally(() => {
          // this.loading = false;
        });
    },

    saveMappings(index, userType) {
      this.loading = true;
      const reviewerData = {
        ...this.filter,
        ...this.content_mappings[index],
        user_type: userType,
      };
     
      axios
        .post("/digital_content/digital_cord_reviewer/save_mapping_coord_Reviewer", reviewerData)
        .then((res) => {
          toastr.success(res.data.message, "success");
          this.getSubjectMappings();
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        });

    },

    getMappingCount(){
      axios
        .post("/digital_content/digital_cord_reviewer/get_mapping_count", this.filter)
        .then((res) => {
          this.mappingCount = res.data.data;
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        });
    }

  },
  mounted() {
  this.getDivisions();
  this.getSubjectMappings();
  this.getTeachers();
  this.getMappingCount();
  },
}
</script>

<style scoped>
.widget-chart {
  text-align: center;
  padding: 2rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
  position: absolute;
  top: 10px;
  left: 5px;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
  margin-left: 10px !important;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
</style>
