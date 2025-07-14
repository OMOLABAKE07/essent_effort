<template>
  <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row" v-if="user">
          <div class="col-md-4">
            <img
              :src="user.user && user.user.image"
              style="max-width: 50%; max-height: 100px;"
            />
          </div>
          <div class="col-md-8">
            <div class="row">
              <div class="col-md-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Staff ID</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    :value="user.user && user.user.userid"
                    readonly
                  />
                </div>
              </div>
              <div class="col-md-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Full Name</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    :value=" user.user &&
                      user.user.lname +
                      ' ' +
                      user.user.fname +
                      ' ' +
                      user.user.mname
                    "
                    readonly
                  />
                </div>
              </div>
              <div class="col-md-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Email</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    :value=" user.user && user.user.email"
                    readonly
                  />
                </div>
              </div>
              <div class="col-md-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Phone</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    :value="user.user && user.user.phone"
                    readonly
                  />
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-2">
            <button
              type="button"
              class="btn btn-info btn-sm"
              @click="doLoginAs(user)"
              >
              <!-- v-if="has_permission('core.users.students.login_as')" -->

              Login As
            </button>
          </div>
          <div class="col-md-2"
          >
          <!-- v-if="has_permission('core.structure.school.admin.create')" -->
            <button
              class="btn btn-danger btn-sm"
              type="button"
              @click="removeAdmin"
            >
              Remove
            </button>
          </div>
        </div>
        <div v-show="!user" >
          <Create
            :my_modal="this.$bvModal"
            :school="school"
            @school-admin-attached="getSchoolAdmin"
          />
        </div>
      </div>
      <div class="card-footer d-block text-right">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
      </div>
    </div>
</template>
<script>
import toastr from 'toastr'
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import VueElementLoading from 'vue-element-loading'
import Create from './Create'
export default {
  props: {
    my_modal: Object,
    school: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    Create,
  },
  data() {
    return {
      loading: false,
      school_admins: {},
      user: Object,
    }
  },
  methods: {
    closeMe() {
      this.$emit("school-admin-detached");
      this.my_modal.hide('school-admin')
    },
    getSchoolAdmin() {
      this.loading = true
      axios
        .get(
          this.route('core.structure.school.admin.first', {school_id: this.school.schid}),
        )
        .then((res) => {
          this.user = res.data.data
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false
        })
    },

    removeAdmin() {
      this.$swal({
        title: 'Are you sure?',
        text: 'You want to remove this Staff as this school Administrator',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, remove',
      }).then((result) => {
        if (result.isConfirmed) {
          axios
            .delete(
              this.route('core.structure.school.admin.detach', {
                school_id: this.school.schid,
              }),
            )
            .then((res) => {
              toastr.success('School Admin detached')
              //   this.closeMe()
              this.getSchoolAdmin()
              this.$emit('school-admin-detached')
            })
            .catch((err) => {
            })
        }
      })
    },

    doLoginAs(rec) {
      this.$swal({
        icon: 'info',
        title: 'Login As ' + rec.user.lname,
        text: 'Are you sure you want to perform this operation?',
        showCancelButton: true,
        confirmButtonText: 'Yes Continue!',
        cancelButtonText: 'No, Exit!',
        cancelButtonColor: '#d92550',
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.$inertia.visit(route('dologin'), {
            method: 'post',
            data: { id: rec.user_id },
            onFinish: (page) => {
              location.reload()
            },
          })
        } else {
          this.$swal('Cancelled', 'Operation Cancelled', 'info')
        }
      })
    },
  },
  mounted() {
    this.getSchoolAdmin()
  },
}
</script>

<style></style>
