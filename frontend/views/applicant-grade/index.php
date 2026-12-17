<?php

$this->title = $title;
$labels = [
    'semester_id' => Yii::t('frontend', 'Semester'),
    'course_id' => Yii::t('frontend', 'Course'),
    'grade' => Yii::t('frontend', 'Grade'),
];
echo $this->render('/registration/_details', compact(
    'context', 'title', 'applicant', 'rows', 'detail', 'fields', 'summaryFields', 'options', 'editable', 'labels'
));
