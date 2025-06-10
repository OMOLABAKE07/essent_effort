<template>
  <div class="col-12">
    <div class="row">
      <div class="col-md-7">
        
      </div>
      <div class="col-md-5">
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="card-title">Subject Registration as at {{$page.props.active_week.session_term.session.session_name + ' | ' + $page.props.active_week.session_term.term.term_name }} </h5>
            <div>
              <div class="table-responsive-sm">
                <table
                  class="table table-sm table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th>Class Arm</th>
                      <th>Subjects</th>
                      <th>Reg Students</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(tch, index) in subjectTeacher" :key="index">
                      <td>{{ tch.prog_name}} {{ tch.class_name }} {{ tch.arm_name }}</td>
                      <td>{{ tch.subject_name }}</td>
                      <td>{{ tch.no_of_reg }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- <div class="main-card mb-3 card">
          <div class="card-body">
            <h5 class="card-title">Activity Logs</h5>
            <div
              class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column"
            >
              <div class="vertical-timeline-element">
                <div>
                  <span class="vertical-timeline-element-icon bounce-in">
                    <i class="badge badge-dot badge-dot-xl badge-success"></i>
                  </span>
                  <div class="vertical-timeline-element-content bounce-in">
                    <div>
                      Logged In Just now
                    </div>
                    <p>&nbsp;</p>
                  </div>
                </div>
              </div>
              <div class="vertical-timeline-element">
                <div>
                  <span class="vertical-timeline-element-icon bounce-in">
                    <i class="badge badge-dot badge-dot-xl badge-warning"></i>
                  </span>
                  <div class="vertical-timeline-element-content bounce-in">
                    <div>
                      Uploaded score for all students
                    </div>
                    <p>&nbsp;</p>
                  </div>
                </div>
              </div>

              <div class="vertical-timeline-element">
                <div>
                  <span class="vertical-timeline-element-icon bounce-in">
                    <i class="badge badge-dot badge-dot-xl badge-danger"></i>
                  </span>
                  <div class="vertical-timeline-element-content bounce-in">
                    <div>
                      Approved All student score
                    </div>
                    <p>&nbsp;</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> -->
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from 'vue-element-loading'
export default {
  components: {
    VueElementLoading,
  },
  data() {
    return {
      classTeacher: [],
      subjectTeacher: [],
      clLoading: false,
      stLoading: false,
    }
  },
  mounted() {
    this.getClassTeacher()
    this.getSubjectTeacher()
  },
  methods: {
    getClassTeacher() {
      this.clLoading = true
      axios
        .get(this.route('info.classTeacher'))
        .then((res) => {
          this.classTeacher = res.data
          this.clLoading = false
        })
        .catch((err) => {
          // console.log(err)
          this.clLoading = false
        })
    },
    getSubjectTeacher() {
      this.stLoading = true
      axios
        .get(this.route('info.subjectTeacher'))
        .then((res) => {
          this.subjectTeacher = res.data
          this.stLoading = false
        })
        .catch((err) => {
          // console.log(err)
          this.stLoading = false
        })
    },
  },
}
</script>

<style lang="scss" scoped>
.vertical-timeline::before {
  left: 7px !important;
}
.vertical-timeline-element-icon {
  left: 0 !important;
}
.vertical-timeline-element-content {
  margin-left: 28px !important;
}
</style>
