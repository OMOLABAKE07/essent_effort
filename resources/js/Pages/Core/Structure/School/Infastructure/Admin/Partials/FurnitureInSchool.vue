<template>
  <div class="card">
    <VueElementLoading
      :active="instLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="row">
        <div class="col-md-12 mb-3"></div>
        <div class="col-md-12">
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th rowspan="2">#</th>
                  <th rowspan="2">School Details</th>
                  <th rowspan="2">School Code</th>
                  <th rowspan="2">Total Student</th>
                  <th colspan="2">Total Chair</th>
                  <th colspan="2">Total Desk</th>
                </tr>
                <tr>
                  <th>Available</th>
                  <th>Required</th>
                  <th>Available</th>
                  <th>Required</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(sch, index) in schools" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>{{ sch.school_name }}</td>
                  <td>{{ sch.school_code }}</td>
                  <td>
                    {{ sch.tot_student }}
                  </td>
                  <td class="table-success">
                    {{ sch.tot_chair }}
                  </td>
                  <td class="table-danger">
                    {{ sch.tot_student - sch.tot_chair }}
                  </td>
                  <td class="table-success">
                    {{ sch.tot_desk }}
                  </td>
                  <td class="table-danger">
                    {{ sch.tot_student - sch.tot_desk }}
                  </td>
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
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    parameters: Object,
  },
  components: {
    VueElementLoading,
  },

  data: function () {
    return {
      instLoading: false,
      schools: {},
      current: {},
    };
  },
  methods: {
    setCurrent(school) {
      this.current = school;
    },
    fetchStudentTeacherRatioData(filters = null, url = false) {
      this.instLoading = true;
      let uri = url
        ? url
        : this.route(
            "core.structure.school.infrastructure.admin.furniture_in_schoool"
          );
      axios
        .post(uri, { filters: this.parameters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.instLoading = false;
        });
    },
    closeMe() {
      this.my_modal.hide("furniture_in_school");
    },
  },
  mounted() {
    this.fetchStudentTeacherRatioData();
  },
};
</script>
