<template>
 <div class="main-card mb-3 card">
     
    <div class="card-body">
        <h5 class="card-title">Quick Links </h5>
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
                <a href="core/structure/school/manage_class" v-if="has_permission('core.structure.school.update')" class="btn btn-sm btn-primary mb-3">Upload Logo</a>
                <a href="core/structure/school/manage_class" v-if="has_permission('core.structure.school.class.manage')" class="btn btn-sm btn-primary mb-3">Add Class Arm</a>
          </div>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <span class="vertical-timeline-element-date">Stage 1</span>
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
                <a href="core/users/teachers" v-if="has_permission('core.users.teachers.index')" class="btn btn-sm btn-primary mb-3">Add Teachers</a>
              <a href="core/users/students" v-if="has_permission('core.users.students.index')" class="btn btn-sm btn-primary mb-3">Add Students</a>
              <a href="position" v-if="has_permission('position.manage')" class="btn btn-sm btn-primary mb-3">Appoint School Head</a>
          </div>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <span class="vertical-timeline-element-date">Stage 2</span>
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
            <a href="core/structure/registration/class_teacher" v-if="has_permission('core.users.teachers.index')" class="btn btn-sm btn-primary mb-3">Add Class Teachers</a>
              <a href="core/structure/registration/subject_teacher" v-if="has_permission('core.users.teachers.index')" class="btn btn-sm btn-primary mb-3">Add Subject Teachers</a>
              <a href="core/structure/registration/student_subject" v-if="has_permission('core.users.students.index')"  class="btn btn-sm btn-primary mb-3">Register Subjects</a>
              <a href="core/structure/registration/student_subject/elective" v-if="has_permission('core.users.students.index')"  class="btn btn-sm btn-primary mb-3">Register Trade-Subjects</a>
          </div>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <span class="vertical-timeline-element-date">Stage 3</span>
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
            <a href="result/admin/uploads"  class="btn btn-sm btn-primary mb-3">Upload Score</a>
              <a href="result/admin/consideration" v-if="has_permission('result.admin.consideration.view')" class="btn btn-sm btn-primary mb-3">Approve Scores</a>
              <!-- <a href="#" class="btn btn-sm btn-primary mb-3" v-if="has_permission('result.admin.consideration.view')">Publish Result</a> -->
          </div>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <span class="vertical-timeline-element-date">Stage 4</span>
        </div>
      </div>
    </div>
  </div>
    </div>
 </div>
  
</template>

<script>
export default {}
</script>

<style></style>
