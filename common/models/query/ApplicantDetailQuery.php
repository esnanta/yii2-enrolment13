<?php

namespace common\models\query;

use common\base\BaseQuery;
use common\models\Applicant;

abstract class ApplicantDetailQuery extends BaseQuery
{
    private bool $includeArchivedApplicants = false;

    public function active(): static
    {
        $this->includeArchivedApplicants = false;
        return parent::active();
    }

    public function deleted(): static
    {
        $this->includeArchivedApplicants = true;
        return parent::deleted();
    }

    public function withDeleted(): static
    {
        $this->includeArchivedApplicants = true;
        return parent::withDeleted();
    }

    public function prepare($builder)
    {
        $query = parent::prepare($builder);
        if (!$this->includeArchivedApplicants) {
            $applicantId = $this->qualify('applicant_id');
            $query->andWhere(['or', [$applicantId => null], ['in', $applicantId, Applicant::find()->select('id')]]);
        }
        return $query;
    }
}
