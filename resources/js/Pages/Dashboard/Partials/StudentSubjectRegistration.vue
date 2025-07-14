<template>
  <div class="card mb-3">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
          />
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
</template>

<script>
import VueElementLoading from 'vue-element-loading'
export default {
  props:{
    user_id: String
  },
  components: {
    VueElementLoading,
  },
  data() {
    return {
      subjectTeacher: [],
      loading:false
    }
  },
  mounted() {
    this.getSubjectTeacherStudentRegistration()
  },
  methods: {
    
    getSubjectTeacherStudentRegistration() {
      this.loading = true
      axios
        .get(this.route('info.subjectTeacher', {user_id: this.user_id}))
        .then((res) => {
          this.subjectTeacher = res.data
          this.loading = false
        })
        .catch((err) => {
          // console.log(err)
          this.loading = false
        })
    },
  },
}
</script>

<style>

</style>