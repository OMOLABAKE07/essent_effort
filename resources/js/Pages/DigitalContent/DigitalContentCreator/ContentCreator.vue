<template>
  <div>
    <div class="row">
      <!-- <VueElementLoading
              spinner="line-scale"
              color="var(--primary)"
              :active="loading"
            /> -->

      <div class="col-md-6">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div
            class="widget-chart-content d-flex justify-content-center align-items-center"
          >
            <div class="widget-chart-flex">
              <div
                class="widget-title p-2"
                style="
                  border: 1px solid #0b5a04;
                  border-radius: 50%;
                  background-color: #0b5a04;
                "
              >
                <i
                  class="vsm-icon text-white fas fa-book"
                  style="font-size: 22px"
                ></i>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-5"
                style="border-left: 1px solid black; font-weight: bolder"
              >
                <span style="font-size: 20px; color: #038201">
                  {{ mappingCount.subjectCount }}
                </span>
                <br />
                <span> Subject </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div
            class="widget-chart-content d-flex justify-content-center align-items-center"
          >
            <div class="widget-chart-flex">
              <div
                class="widget-title p-2"
                style="
                  border: 1px solid #0b5a04;
                  border-radius: 50%;
                  background-color: #0b5a04;
                "
              >
                <i
                  class="vsm-icon text-white fa fa-users"
                  style="font-size: 22px"
                ></i>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-5"
                style="border-left: 1px solid black; font-weight: bolder"
              >
                <span>
                  <span style="font-size: 20px; color: #038201">
                    {{ mappingCount.contentCreatorCount }}
                  </span>
                  <br />
                  <span> Content creator </span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="main-card mb-3 mt-3 card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header">
        <div
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Content Creator
          {{ selectedClass ? "for " + selectedClass[0].name : "" }}
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-5 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Division</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.divisionId"
                @change="getClasses(filter.divisionId)"
              >
                <option value="">-- Select Division --</option>
                <option v-for="div in divisions" :key="div.id" :value="div.id">
                  {{ div.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-5 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getClassesLoading == true">
                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                </span>
                <span class="input-group-text">Class</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.classId"
                @change="setSelectedClass"
              >
                <option value="">-- Select Class --</option>
                <option
                  v-for="cls in division_classes"
                  :key="cls.id"
                  :value="cls.id"
                >
                  {{ cls.name }}
                </option>
              </select>
            </div>
          </div>
          <div
            class="col-md-2 mb-3 align-items-center d-flex"
            v-if="filter.divisionId && filter.classId"
          >
            <button
              class="btn btn-sm btn-alternate btn-block"
              @click="
                getSubjectMappings();
                getMappingCount();
              "
            >
              FETCH
            </button>
          </div>
        </div>
        <br />
        <!-- <div v-if="(prog_id !== '')&&(classDescId !== '')" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                            Select from the list of subjects below and allocate teacher to the subject

                        </div> -->
        <div class="mb-3 card card-body" v-if="content_mappings.length">
          <table class="able table-hover table-bordered table-sm">
            <thead>
              <th>#</th>
              <th width="40%">Subject Name</th>
              <th width="50%">Teachers Name</th>
            </thead>
            <tbody>
              <tr v-for="(mapping, i) in content_mappings" :key="i">
                <td>{{ i + 1 }}</td>
                <td>{{ mapping.subject_name }}</td>
                <td>
                  <div class="d-flex">
                    <v-select
                      style="width: 100%"
                      label="teacher_name"
                      v-model="selected_teacher[i]"
                      :options="teacher_name"
                      @input="setSelected(selected_teacher[i], i)"
                    ></v-select>
                    <span class="ml-3">
                      <button class="btn btn-dark" @click="saveMappings(i)">
                        Add
                      </button>
                    </span>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-else>
          <div class="alert alert-warning text-center">
            Select filters to fetch data
          </div>
        </div>
      </div>
      <!-- <div class="d-block text-right card-footer">
                        <pagination :links="subject_teachers.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                    </div> -->
    </div>
  </div>
</template>
  
  <script>
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";
import swal from "sweetalert";
import toastr from "toastr";
export default {
  components: {
    VueElementLoading,
    "v-select": vSelect,
  },
  data() {
    return {
      divisions: {},
      division_classes: {},
      class_subject: {},
      getClassesLoading: false,
      loading: false,
      teacher_name: [],
      selected_teacher: [],
      selectedClass: "",
      filter: {
        classId: "",
        divisionId: "",
        teacher_id: "",
      },
      class_name: "",
      content_mappings: "",
      mappingCount: "",
    };
  },
  methods: {
    setSelected(input, i) {
      this.content_mappings[i].user_id = this.selected_teacher[i].teacher_id;
    },

    setSelectedClass() {
      this.selectedClass = this.division_classes.filter(
        (e) => e.id == this.filter.classId
      );
    },
    getClasses() {
      this.filter.classId = "";
      this.getClassesLoading = true;

      axios
        .get("/api/division/" + this.filter.divisionId)
        .then((res) => {
          this.division_classes = res.data.data;
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    getSubjectMappings() {
      this.loading = true;
      this.selected_teacher = [];
      axios
        .post(
          "/digital_content/content_creator/get_subject_teacher",
          this.filter
        )
        .then((res) => {
          this.content_mappings = res.data.data;

          res.data.data.forEach((e, i) => {
            if (e.user_id && e.lname && e.fname) {
              let selected = {
                teacher_id: e.user_id,
                teacher_name: e.lname + " " + e.fname,
              };
              this.selected_teacher[i] = selected;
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

    getDivisions() {
      let url = this.route(
        "digital_content.content_creator.get_divisions_mapping"
      );
      axios.get(url).then((res) => {
        this.divisions = res.data.data;
      });
    },
    getTeachers(filter = null, url = false) {
      // this.loading = true;
      let uri = url
        ? url
        : this.route("digital_content.content_creator.getTeachers");
      axios
        .post(uri, { filter: filter })
        .then((res) => {
          this.teachers = res.data.data;
          this.teacher_name = this.teachers.map((teacher) => {
            const fullname = teacher.fname + " " + teacher.lname;
            return { teacher_name: fullname, teacher_id: teacher.user_id };
          });
        })
        .catch((err) => {})
        .finally(() => {
          // this.loading = false;
        });
    },

    saveMappings(index) {
      this.loading = true;
      const data = { ...this.filter, ...this.content_mappings[index] };
      axios
        .post("/digital_content/content_creator/save_mapping", data)
        .then((res) => {
          toastr.success(res.data.message, "success");
          this.getSubjectMappings();
        })
        .catch((err) => {
          swal("Error", "Error", "Error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getMappingCount() {
      axios
        .post(
          "/digital_content/digital_cord_reviewer/get_mapping_count",
          this.filter
        )
        .then((res) => {
          this.mappingCount = res.data.data;
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        });
    },
  },

  mounted() {
    //   this.getAnalytics()
    this.getClasses();
    this.getDivisions();
    this.getTeachers();
    this.getSubjectMappings();
    this.getMappingCount();
  },
  watch: {
    "filter.progId": function () {
      this.getClasses();
    },
  },
};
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