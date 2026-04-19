<?php

/**
 * the ranking data for one team
 */
class Ranking
{
    /**
     * @var int $rank
     */
    public int $rank;

    /**
     * @var int $teamId
     */
    public int $teamId;

    /**
     * @var string $teamName
     */
    public string $teamName;

    /**
     * @var int $numGames
     */
    public int $numGames;

    /**
     * @var int $points
     */
    public int $points;

    /**
     * @var int $win
     */
    public int $win;

    /**
     * @var int $winOvertime
     */
    public int $winOvertime;

    /**
     * @var int $loss
     */
    public int $loss;

    /**
     * @var int $lossOvertime
     */
    public int $lossOvertime;

    /**
     * @var int $goals
     */
    public int $goals;

    /**
     * @var int $goalsDiff
     */
    public int $goalsDiff;

    /**
     * Ranking constructor.
     * @param int $rank
     * @param int $teamId
     * @param string $teamName
     * @param int $numGames
     * @param int $points
     * @param int $win
     * @param int $winOvertime
     * @param int $loss
     * @param int $lossOvertime
     * @param int $goals
     * @param int $goalsDiff
     */
    public function __construct(
        int $rank,
        int $teamId,
        string $teamName,
        int $numGames,
        int $points,
        int $win,
        int $winOvertime,
        int $loss,
        int $lossOvertime,
        int $goals,
        int $goalsDiff
    ) {
        $this->rank = $rank;
        $this->teamId = $teamId;
        $this->teamName = $teamName;
        $this->numGames = $numGames;
        $this->points = $points;
        $this->win = $win;
        $this->winOvertime = $winOvertime;
        $this->loss = $loss;
        $this->lossOvertime = $lossOvertime;
        $this->goals = $goals;
        $this->goalsDiff = $goalsDiff;
    }
}