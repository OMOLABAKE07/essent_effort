<template>
  <div
    class="main-card card"
    v-if="has_permission('core.structure.school.admin.create')"
  >
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="row">
        <div class="col-12">
          <div class="alert alert-danger">
            School Administrator not found. Use any of the action section below
            to set the school Admin
          </div>
        </div>
        <div class="col-8">
          <div class="alert alert-info">
            <p>Choose a Staff from within the school as the school Admin</p>
          </div>
          <form @submit.prevent="attachAdmin">
            <div class="input-group">
              <select class="form-control custom-select" v-model="form1.user">
                <option value="">-- Choose a Staff --</option>
                <option
                  v-for="teacher in teachers"
                  :key="teacher.user_id"
                  :value="teacher.user_id"
                >
                  {{
                    teacher.user &&
                    teacher.user.userid +
                      "-" +
                      teacher.user.lname +
                      " " +
                      teacher.user.fname +
                      " " +
                      teacher.user.mname
                  }}
                </option>
              </select>
              <div class="input-group-prepend">
                <button class="btn btn-alternate" type="submit">
                  Attach Admin
                </button>
              </div>
            </div>
          </form>
        </div>
        <div class="col-1">OR</div>
        <div class="col-3">
          <button
            type="button"
            class="btn btn-primary"
            @click="$bvModal.show('create-new-school-admin')"
          >
            Create New School Admin
          </button>
        </div>
      </div>
    </div>

    <b-modal
      id="create-new-school-admin"
      hide-footer
      title="Create New School Admin"
      size="lg"
    >
      <CreateNewSchoolAdmin
        :my_modal="this.$bvModal"
        :school="school"
        @school-admin-created="emitAction"
      />
    </b-modal>
  </div>
  <div v-else>
    <p>You do no have permission for this</p>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import CreateNewSchoolAdmin from "./AdminCreate";
export default {
  props: {
    my_modal: Object,
    school: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    CreateNewSchoolAdmin,
  },
  data() {
    return {
      loading: false,
      school_admins: {},
      teachers: {},
      form1: {},
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("school-admin");
    },
    emitAction() {
      this.$emit("school-admin-attached", this.teachers);
    },
    attachAdmin() {
      axios
        .put(
          this.route("core.structure.school.admin.attach", {
            school_id: this.school.schid,
          }),
          this.form1
        )
        .then((res) => {
          this.teachers = res.data.data;
          this.$emit("school-admin-attached", this.teachers);
          toastr.success("School Administrator Attached");
          // this.closeMe();
        })
        .catch((err) => {});
    },
    getAllSchoolStaff() {
      axios
        .get(
          this.route("core.users.teachers.school_teacher", {
            school_id: this.school.schid,
          })
        )
        .then((res) => {
          console.log(res.data.data);
          this.teachers = res.data.data;
        })
        .catch((err) => {});
    },
  },
  mounted() {
    this.getAllSchoolStaff();
  },
};
</script>

<style></style>
