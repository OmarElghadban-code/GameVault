<?php
function parameterizedQuery($dbc, $query, $types, ...$params)
{
    $stmt = mysqli_prepare($dbc, $query);

    if ($stmt)
    {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);

        return mysqli_stmt_get_result($stmt);
    }

    return false;
}
?>
