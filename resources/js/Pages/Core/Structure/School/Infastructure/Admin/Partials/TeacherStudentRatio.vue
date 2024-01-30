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
                  <th>#</th>
                  <th>School Details</th>
                  <th>School Code</th>
                  <th>Total Teachers</th>
                  <th>Total Student</th>
                  <th>Ratio</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(sch, index) in schools" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>{{ sch.school_name }}</td>
                  <td>{{ sch.school_code }}</td>
                  <td>
                    {{ sch.tot_teachers }}
                  </td>
                  <td>
                    {{ sch.tot_student }}
                  </td>
                  <td>
                    {{ "1 :" + parseInt(sch.tot_student / sch.tot_teachers) }}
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
            "core.structure.school.infrastructure.admin.teacher_student_ratio"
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
      this.my_modal.hide("set-quota");
    },
  },
  mounted() {
    this.fetchStudentTeacherRatioData();
  },
};
</script>
