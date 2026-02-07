#include <stdio.h>          /* printf()                 */
#include <stdlib.h>         /* exit(), malloc(), free() */
#include <sys/types.h>      /* key_t, sem_t, pid_t      */
#include <sys/shm.h>        /* shmat(), IPC_RMID        */
#include <errno.h>          /* errno, ECHILD            */
#include <semaphore.h>      /* sem_open(), sem_destroy(), sem_wait().. */
#include <fcntl.h>          /* O_CREAT, O_EXEC          */
#include <unistd.h>
#include <stdbool.h>

#define N 5

int main()
{
	pid_t pid[N] ;
	int i, child_status, shmid, shmid1[N], *p, *leafVal[N] ;
	key_t shmkey,shmkey1[N] ;
	
	
	
	shmkey = ftok("/dev/null" ,5) ;
	shmid = shmget (shmkey, sizeof (int), 0777 | IPC_CREAT) ;
	
	for(i = 0 ; i < N ; i++)
	{
		shmkey1[i] = ftok("/dev/null" ,6+i) ;
		shmid1[i] = shmget (shmkey1[i], sizeof (int), 0777 | IPC_CREAT) ;
		
		if(shmid1[i] < 0)
		{
			perror ("shmget\n");
        	exit (1);
		}
		
		leafVal[i] = (int *) shmat(shmid1[i], 0, 0) ;
		*leafVal = i ;
	} 
	
	if(shmid < 0)
	{
		perror ("shmget\n");
        	exit (1);
	}
	
	p = (int *) shmat(shmid, 0, 0) ;
	*p = 0 ;
	


	for(i = 0 ; i < N ; i++)
	{
		pid[i] = fork() ;
		if(pid[i] == 0 )
		{
			break ;
		}
		else if(pid[i] < 0)
		{
			printf("fork failed\n") ;
		}
	}

	system("clear") ;
	
	for(i = 0 ; i < N ; i++)
	{
		if(pid[i] == 0)
		{
			for(int j = 0 ; j < N ; j++)
			{
				*p += *leafVal[j] ;
			}
			
			printf("Iam Child %d and my p value is : %d\n",i, *p) ;

			exit(0) ;
		}
		else
		{
			waitpid(pid[i], &child_status, 0);
			sleep(5) ;
			if(WIFEXITED(child_status) )
			{
				shmdt(*p) ;
				shmctl(shmid , IPC_RMID, 0) ;
				shmdt(*leafVal) ;
				shmctl(shmid1 , IPC_RMID, 0) ;
			}
		}
	}
	
	exit(0) ;
}
